"""
Builds a cPanel-ready release of ICONHOD:

    python -I deploy/build-release.py

Produces, in C:/Users/user/Documents/iconhod-release/:
    iconhod.zip   the whole app: production dependencies only, built assets, uploads, a production .env
    iconhod.sql   the database (content, settings, admin user, roles) without local test activity

The local project is never modified: everything happens in a staging copy.
"""
import os
import re
import shutil
import subprocess
import sys
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = Path('C:/Users/user/Documents/iconhod-release')
STAGE = OUT / 'staging'
PHP = 'C:/php84/php.exe'
COMPOSER = 'C:/ProgramData/ComposerSetup/bin/composer.phar'
MYSQLDUMP = 'C:/xampp/mysql/bin/mysqldump.exe'
DB = 'iconhod'

# Never shipped (relative to the project root, forward slashes)
SKIP_DIRS = {
    'node_modules', '.git', '.idea', '.vscode', 'tests', 'deploy',
    'public/storage', 'public/hot',
    'storage/logs', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views',
    'storage/app/private/livewire-tmp', 'storage/app/livewire-tmp', 'storage/pail',
}
SKIP_FILES = {'.env', '.env.backup', '.env.production', '.phpunit.result.cache', 'bootstrap/cache/packages.php',
              'bootstrap/cache/services.php', 'bootstrap/cache/config.php', 'bootstrap/cache/routes-v7.php',
              'bootstrap/cache/events.php', 'CLAUDE.md', 'AGENTS.md'}

# Tables shipped as structure only: caches, queues, sessions and local test activity
EMPTY_TABLES = ['cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'sessions', 'password_reset_tokens',
                'page_views', 'whatsapp_clicks', 'mail_logs', 'notifications',
                'enquiries', 'enquiry_notes', 'subscribers', 'newsletters', 'newsletter_sends', 'newsletter_clicks']


def run(cmd, cwd=None, **kw):
    print('  $', ' '.join(str(c) for c in cmd))
    return subprocess.run(cmd, cwd=cwd, check=True, **kw)


def step(msg):
    print(f'\n== {msg}')


def copy_project():
    step('Copying project to staging')
    if STAGE.exists():
        shutil.rmtree(STAGE)
    for dirpath, dirnames, filenames in os.walk(ROOT):
        rel = Path(dirpath).relative_to(ROOT).as_posix()
        rel = '' if rel == '.' else rel
        keep = []
        for d in dirnames:
            r = f'{rel}/{d}' if rel else d
            full = Path(dirpath) / d
            if r in SKIP_DIRS or full.is_symlink() or os.path.islink(full):
                continue
            keep.append(d)
        dirnames[:] = keep
        target = STAGE / rel
        target.mkdir(parents=True, exist_ok=True)
        for f in filenames:
            r = f'{rel}/{f}' if rel else f
            if r in SKIP_FILES or f.endswith('.log'):
                continue
            shutil.copy2(Path(dirpath) / f, target / f)
    # Empty runtime folders Laravel expects
    for d in ['storage/logs', 'storage/framework/cache/data', 'storage/framework/sessions',
              'storage/framework/views', 'bootstrap/cache']:
        (STAGE / d).mkdir(parents=True, exist_ok=True)
        (STAGE / d / '.gitignore').write_text('*\n!.gitignore\n')


def production_env():
    step('Writing production .env')
    lines = (ROOT / '.env').read_text(encoding='utf-8').splitlines()
    override = {
        'APP_ENV': 'production',
        'APP_DEBUG': 'false',
        'APP_URL': 'https://YOUR-DOMAIN.co.ke',
        'LOG_LEVEL': 'error',
        'LOG_STACK': 'daily',
        'DB_HOST': 'localhost',
        'DB_PORT': '3306',
        'DB_DATABASE': 'CPANELUSER_iconhod',
        'DB_USERNAME': 'CPANELUSER_iconhod',
        'DB_PASSWORD': 'PASTE-THE-DATABASE-PASSWORD',
        'SESSION_SECURE_COOKIE': 'true',
    }
    drop = {'ADMIN_PASSWORD'}  # the admin account already exists in the database
    out, seen = [], set()
    for line in lines:
        m = re.match(r'^([A-Z0-9_]+)=', line)
        if m:
            key = m.group(1)
            if key in drop:
                continue
            if key in override:
                out.append(f'{key}={override[key]}')
                seen.add(key)
                continue
        out.append(line)
    for k, v in override.items():
        if k not in seen:
            out.append(f'{k}={v}')
    (STAGE / '.env').write_text('\n'.join(out) + '\n', encoding='utf-8')


def root_htaccess():
    # Only used if the site lives directly in public_html (see DEPLOYMENT.md, option B)
    (STAGE / '.htaccess').write_text(
        '# Sends every request into /public. Not needed when the domain points at /public directly.\n'
        '<IfModule mod_rewrite.c>\n'
        '    RewriteEngine On\n'
        '    RewriteRule ^(\\.env|\\.git|composer\\.(json|lock)|artisan)$ - [F,L]\n'
        '    RewriteRule ^(.*)$ public/$1 [L]\n'
        '</IfModule>\n'
        '<FilesMatch "^\\.">\n'
        '    Require all denied\n'
        '</FilesMatch>\n')


def production_dependencies():
    step('Installing production PHP dependencies (dev tools removed)')
    run([PHP, COMPOSER, 'install', '--no-dev', '--optimize-autoloader', '--no-interaction', '--no-scripts',
         '--no-progress'], cwd=STAGE)
    step('PHP extensions the server must have')
    run([PHP, COMPOSER, 'check-platform-reqs', '--no-dev', '--no-interaction'], cwd=STAGE)


def make_zip():
    step('Zipping')
    target = OUT / 'iconhod.zip'
    if target.exists():
        target.unlink()
    count = 0
    with zipfile.ZipFile(target, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as z:
        for dirpath, dirnames, filenames in os.walk(STAGE):
            rel = Path(dirpath).relative_to(STAGE).as_posix()
            if not filenames and not dirnames:
                z.writestr(rel + '/', '')
            for f in filenames:
                full = Path(dirpath) / f
                arc = (Path(rel) / f).as_posix() if rel != '.' else f
                z.write(full, arc)  # forward slashes: extracts correctly on Linux
                count += 1
    print(f'  {count} files, {target.stat().st_size / 1048576:.1f} MB -> {target}')


def dump_database():
    step('Exporting database')
    base = [MYSQLDUMP, '-uroot', '--single-transaction', '--skip-lock-tables', '--no-tablespaces',
            '--default-character-set=utf8mb4', '--skip-comments', '--hex-blob']
    target = OUT / 'iconhod.sql'
    ignore = [f'--ignore-table={DB}.{t}' for t in EMPTY_TABLES + ['media']]
    with open(target, 'wb') as fh:
        fh.write(b'SET FOREIGN_KEY_CHECKS=0;\n')
        run(base + ignore + [DB], stdout=fh)
        run(base + ['--no-data', DB] + EMPTY_TABLES, stdout=fh)
        # Photos attached to (test) enquiries are not shipped
        run(base + [DB, 'media', "--where=model_type NOT LIKE '%Enquiry%'"], stdout=fh)
        fh.write(b'SET FOREIGN_KEY_CHECKS=1;\n')
    sql = target.read_text(encoding='utf-8', errors='ignore')
    print(f'  {target.stat().st_size / 1024:.0f} KB -> {target}')
    for local in ['127.0.0.1', 'localhost:8010', '.test']:
        if local in sql:
            print(f'  NOTE: the export still mentions "{local}" (e.g. a settings email). Update it in the admin after going live.')


if __name__ == '__main__':
    OUT.mkdir(parents=True, exist_ok=True)
    step('Building front-end assets')
    run(['npm.cmd', 'run', 'build'], cwd=ROOT)
    copy_project()
    production_env()
    root_htaccess()
    production_dependencies()
    make_zip()
    dump_database()
    shutil.rmtree(STAGE, ignore_errors=True)
    print(f'\nDone. Upload {OUT / "iconhod.zip"} and import {OUT / "iconhod.sql"} (see DEPLOYMENT.md).')
