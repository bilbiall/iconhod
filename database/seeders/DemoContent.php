<?php

namespace Database\Seeders;

/** Demo / starter content used by DemoContentSeeder. Edit freely in the admin afterwards. */
class DemoContent
{
    public static function serviceData(): array
    {
        return [
            [
                'title' => 'Architectural & Construction Design',
                'slug' => 'architectural-design',
                'nav_title' => 'Architectural Design',
                'icon' => 'compass',
                'image' => 'drawing-plans',
                'cover' => 'house-timber-facade',
                'short_description' => 'Architectural drawings, 3D designs and innovative building design.',
                'intro' => 'Every great building starts on paper. We turn your idea, your plot and your budget into drawings that are beautiful, buildable and ready for approval.',
                'included_items' => ['Site analysis and concept sketches', 'Architectural drawings for county approval', 'Photo-real 3D renders and walkthroughs', 'Structural coordination with engineers', 'Bill of quantities support', 'Design revisions until you are happy'],
            ],
            [
                'title' => 'Building Construction',
                'slug' => 'building-construction',
                'nav_title' => 'Construction',
                'icon' => 'crane',
                'image' => 'site-foundation',
                'cover' => 'villa-dusk',
                'short_description' => 'Full construction, from the foundation to the finish.',
                'intro' => 'One accountable team runs your build: setting out, foundations, walling, roofing and finishes, with clear stages and regular updates on site.',
                'included_items' => ['Setting out and foundations', 'Walling, slabs and roofing', 'Plumbing and electrical coordination', 'Quality checks at every stage', 'Progress photos and updates on WhatsApp', 'Final snagging and handover'],
            ],
            [
                'title' => 'Interior Design',
                'slug' => 'interior-design',
                'nav_title' => 'Interior Design',
                'icon' => 'lamp',
                'image' => 'living-warm-lounge',
                'cover' => 'living-open-plan',
                'short_description' => 'Concept, materials, colour and lighting for homes, offices and commercial spaces.',
                'intro' => 'We design interiors that feel calm, look considered and work hard every day, from the mood board to the last cushion.',
                'included_items' => ['Space planning and furniture layouts', 'Mood boards and material palettes', 'Colour and lighting design', '3D interior visuals', 'Custom joinery details', 'Sourcing and styling'],
            ],
            [
                'title' => 'Interior Fit-Outs',
                'slug' => 'interior-fit-outs',
                'nav_title' => 'Fit-Outs',
                'icon' => 'layout',
                'image' => 'office-green',
                'cover' => 'office-corridor',
                'short_description' => 'Complete interior fit-outs for homes, offices and shops.',
                'intro' => 'Hand us an empty shell and get back a finished space: partitions, ceilings, flooring, joinery, lighting and paint, delivered on one programme.',
                'included_items' => ['Office and retail fit-outs', 'Residential interior finishing', 'Flooring, wall finishes and paint', 'Lighting and electrical fit-out', 'Joinery and built-in storage', 'Project management to handover'],
            ],
            [
                'title' => 'Kitchens & Cabinetry',
                'slug' => 'kitchens-cabinetry',
                'nav_title' => 'Kitchens & Cabinetry',
                'icon' => 'cabinet',
                'image' => 'kitchen-marble',
                'cover' => 'kitchen-white',
                'short_description' => 'Custom kitchens, cabinets and wardrobes.',
                'intro' => 'Kitchens and wardrobes made to measure for the way you live, with durable carcasses, soft-close hardware and worktops that last.',
                'included_items' => ['Kitchen layout and 3D design', 'Custom kitchen cabinets', 'Wardrobes and walk-in closets', 'Quartz, granite and solid-surface tops', 'Soft-close hardware and fittings', 'Professional installation'],
            ],
            [
                'title' => 'Aluminium Works',
                'slug' => 'aluminium-works',
                'nav_title' => 'Aluminium Works',
                'icon' => 'window',
                'image' => 'glass-stair',
                'cover' => 'house-terrace-pool',
                'short_description' => 'Aluminium windows, doors, partitions and shopfronts.',
                'intro' => 'Slim, strong and weather-tight aluminium for homes and commercial buildings, fabricated and fitted by our own team.',
                'included_items' => ['Sliding and casement windows', 'Aluminium and glass doors', 'Office glass partitions', 'Shopfronts and curtain walling', 'Balustrades and shower screens', 'Measuring, fabrication and fitting'],
            ],
            [
                'title' => 'Gypsum Ceilings & Partitions',
                'slug' => 'gypsum-ceilings-partitions',
                'nav_title' => 'Gypsum Ceilings',
                'icon' => 'ceiling',
                'image' => 'interior-timber-ceiling',
                'cover' => 'living-neutral',
                'short_description' => 'Modern gypsum ceilings, bulkheads and partitions.',
                'intro' => 'Clean ceilings with hidden lighting, crisp bulkheads and quick dry-wall partitions that change how a room feels.',
                'included_items' => ['Suspended gypsum ceilings', 'Bulkheads with cove and LED lighting', 'Dry-wall partitions', 'Acoustic and moisture-resistant boards', 'Cornices and finishing', 'Ceiling repairs and upgrades'],
            ],
            [
                'title' => 'Container Homes',
                'slug' => 'container-homes',
                'nav_title' => 'Container Homes',
                'icon' => 'container',
                'image' => 'house-cladding',
                'cover' => 'house-cladding',
                'short_description' => 'Modern container homes, offices and studios.',
                'intro' => 'Shipping containers turned into insulated, comfortable homes, offices and studios: fast to build, easy to move and striking to look at.',
                'included_items' => ['Container sourcing and inspection', 'Design and space planning', 'Insulation and ventilation', 'Windows, doors and cladding', 'Plumbing, electrical and finishes', 'Delivery and placement on site'],
            ],
            [
                'title' => 'Modular & Prefab Homes',
                'slug' => 'modular-prefab-homes',
                'nav_title' => 'Modular & Prefab',
                'icon' => 'cube',
                'image' => 'interior-aframe',
                'cover' => 'house-minimal-white',
                'short_description' => 'Modular homes and anything we can fabricate.',
                'intro' => 'Homes and structures built as modules in a controlled workshop, then assembled on your site in a fraction of the usual time.',
                'included_items' => ['Modular home design', 'Light-gauge steel and timber frames', 'Factory-quality finishes', 'Fast assembly on site', 'Extensions and garden rooms', 'Custom fabrication'],
            ],
            [
                'title' => 'Furniture & Home Staging',
                'slug' => 'furniture-home-staging',
                'nav_title' => 'Furniture & Staging',
                'icon' => 'chair',
                'image' => 'chair-corner',
                'cover' => 'living-cream',
                'short_description' => 'Custom furniture and staging that make spaces sale- or rent-ready.',
                'intro' => 'Made-to-order furniture and short-term staging that help a property photograph beautifully and let or sell faster.',
                'included_items' => ['Custom sofas, beds and tables', 'TV units and feature walls', 'Home staging for sale or rent', 'Airbnb and short-let setups', 'Soft furnishings and decor', 'Delivery and styling'],
            ],
        ];
    }

    public static function defaultFaqs(string $title): array
    {
        return [
            ['question' => 'How much does it cost?', 'answer' => 'Every project is different, so we price after understanding your space, finishes and timeline. Send us your idea on WhatsApp or use the quote form and we will give you a clear, itemised quotation.'],
            ['question' => 'Do you work outside Nairobi?', 'answer' => 'Yes. We take on projects across Kenya. Tell us your location when you enquire and we will confirm site visit arrangements.'],
            ['question' => 'How long does it take?', 'answer' => 'Timelines depend on size and scope. Once we have visited the site we share a programme with clear stages, so you know what happens and when.'],
            ['question' => 'Can you handle design and the work itself?', 'answer' => 'Yes, that is what we do best. '.$title.' can be delivered as part of a full design-to-build package, with one team from the entrance to the finish.'],
        ];
    }

    public static function projectData(): array
    {
        return [
            [
                'title' => 'Contemporary Family Residence', 'slug' => 'contemporary-family-residence', 'service' => 'building-construction',
                'location' => 'Nairobi', 'year' => 2025, 'client_type' => 'Residential', 'cover' => 'villa-dusk',
                'gallery' => ['villa-dusk', 'living-open-plan', 'kitchen-white', 'bedroom-calm', 'glass-stair'],
                'before' => null, 'after' => null, 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'A growing family wanted a home that felt open and bright by day and warm by night, with space to host and a garden at its heart.',
                'solution' => 'We designed a two-storey home that wraps around a mature tree, with full-height glazing on the garden side and solid, timber-clad walls facing the street.',
                'result' => 'A calm, private home where the living spaces open fully to the garden and the lighting makes the house glow after dark.',
            ],
            [
                'title' => 'Timber & Glass House', 'slug' => 'timber-glass-house', 'service' => 'architectural-design',
                'location' => 'Kiambu', 'year' => 2025, 'client_type' => 'Residential', 'cover' => 'house-timber-facade',
                'gallery' => ['house-timber-facade', 'living-warm-lounge', 'interior-timber-ceiling', 'bedroom-styled'],
                'before' => 'house-timber-facade-concept', 'after' => 'house-timber-facade', 'before_label' => 'Concept', 'after_label' => 'Completed', 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'Design a family home with a strong street presence, natural materials and a sheltered entrance court.',
                'solution' => 'A folded roof, vertical timber cladding and a double-height glazed entrance, drawn and rendered before a single block was laid.',
                'result' => 'The finished house matches the concept drawings line for line: proof that careful design saves time and money on site.',
            ],
            [
                'title' => 'Poolside Villa', 'slug' => 'poolside-villa', 'service' => 'building-construction',
                'location' => 'Mombasa', 'year' => 2024, 'client_type' => 'Residential', 'cover' => 'villa-pool-white',
                'gallery' => ['villa-pool-white', 'villa-pool-modern', 'house-terrace-pool', 'living-cream'],
                'before' => null, 'after' => null, 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'A holiday home built for heat, light and long days by the water.',
                'solution' => 'Crisp white volumes with deep overhangs for shade, a timber soffit and a terrace that steps straight into the pool.',
                'result' => 'A cool, bright villa that is easy to maintain and ready for guests all year.',
            ],
            [
                'title' => 'Open-Plan Living Makeover', 'slug' => 'open-plan-living-makeover', 'service' => 'interior-design',
                'location' => 'Nairobi', 'year' => 2025, 'client_type' => 'Residential', 'cover' => 'living-open-plan',
                'gallery' => ['living-open-plan', 'living-neutral', 'living-boho', 'chair-corner'],
                'before' => null, 'after' => null, 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'Turn a dark, divided ground floor into one generous space for cooking, dining and relaxing.',
                'solution' => 'We removed a non-structural wall, added a timber feature wall, layered the lighting and planned the furniture around how the family uses the room.',
                'result' => 'A bright, flowing living space that feels twice the size.',
            ],
            [
                'title' => 'Marble & Oak Kitchen', 'slug' => 'marble-oak-kitchen', 'service' => 'kitchens-cabinetry',
                'location' => 'Nakuru', 'year' => 2024, 'client_type' => 'Residential', 'cover' => 'kitchen-marble',
                'gallery' => ['kitchen-marble', 'kitchen-white'],
                'before' => null, 'after' => null, 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'A keen cook needed more storage, a bigger worktop and a kitchen that still looks tidy when guests arrive.',
                'solution' => 'Full-height cabinetry, a waterfall island and hidden appliance garages, finished in warm whites with brass details.',
                'result' => 'A kitchen with a place for everything and room for two people to cook together.',
            ],
            [
                'title' => 'Creative Office Fit-Out', 'slug' => 'creative-office-fit-out', 'service' => 'interior-fit-outs',
                'location' => 'Westlands, Nairobi', 'year' => 2024, 'client_type' => 'Commercial', 'cover' => 'office-green',
                'gallery' => ['office-green', 'office-corridor'],
                'before' => null, 'after' => null, 'youtube_id' => null, 'is_featured' => true,
                'brief' => 'A growing team needed an office that felt more like a studio than a corporate floor.',
                'solution' => 'Glass partitions, a deep green palette, timber floors and plenty of daylight, fitted out over a tight programme.',
                'result' => 'A workplace the team is proud to bring clients to.',
            ],
        ];
    }

    public static function postData(): array
    {
        return [
            [
                'title' => 'How Much Does It Cost to Build a House in Kenya?',
                'slug' => 'cost-to-build-a-house-in-kenya',
                'category' => 'Building Guides',
                'cover' => 'site-steelwork',
                'published_at' => '2026-11-28',
                'author' => 'ICONHOD Team',
                'excerpt' => 'Land, design, approvals, materials and finishes: what really drives the cost of building a home in Kenya, and how to plan your budget.',
                'body' => '<p>It is the first question almost everyone asks us, and the honest answer is: it depends. The good news is that it depends on things you can understand and control. Here is how we break it down with clients.</p><h2>1. Design and approvals</h2><p>Architectural drawings, structural designs and county approvals come first. Good drawings are not an extra cost; they are how you avoid expensive changes on site.</p><h2>2. The structure</h2><p>Foundations, walling, slabs and roofing usually take the biggest share of the budget. Soil conditions, the number of floors and the roof type all make a difference.</p><h2>3. Finishes</h2><p>Finishes are where budgets stretch or shrink the most. Tiles, kitchen cabinets, doors, ceilings and fittings come in every price range, which is why we always itemise them in our quotations.</p><blockquote>The cheapest house is the one you only build once.</blockquote><h2>4. How to plan your budget</h2><ul><li>Get a full design before you start building.</li><li>Ask for an itemised quotation, not a single lump sum.</li><li>Keep a contingency of around 10% for the unexpected.</li><li>Build in clear stages so you can plan your cash flow.</li></ul><p>Want a realistic figure for your plot and your plans? Send us your idea on WhatsApp and we will walk you through it.</p>',
            ],
            [
                'title' => 'Container Homes vs Traditional Homes',
                'slug' => 'container-homes-vs-traditional-homes',
                'category' => 'Container & Modular',
                'cover' => 'house-cladding',
                'published_at' => '2026-11-14',
                'author' => 'ICONHOD Team',
                'excerpt' => 'Speed, cost, comfort and resale: an honest comparison to help you decide which kind of home suits your plot and your plans.',
                'body' => '<p>Container homes have moved from novelty to a serious option for homes, offices and holiday lets. But are they right for you? Here is how they compare with a traditional build.</p><h2>Speed</h2><p>Containers win on time. Much of the work happens off site, so a container home can be ready in weeks rather than months.</p><h2>Comfort</h2><p>Steel boxes get hot. Proper insulation, ventilation and shading are not optional, and they are where a good builder makes all the difference.</p><h2>Flexibility</h2><p>A container home can be moved, extended or sold as a unit. A traditional home is permanent, which can be a strength when it comes to resale value.</p><h2>Our view</h2><p>For studios, offices, guest wings and holiday lets, containers are hard to beat. For a forever family home, a traditional or modular build often makes more sense. We build both, so we will give you a straight answer.</p>',
            ],
            [
                'title' => '5 Kitchen Design Ideas for Modern Kenyan Homes',
                'slug' => 'kitchen-design-ideas-modern-kenyan-homes',
                'category' => 'Interiors',
                'cover' => 'kitchen-marble',
                'published_at' => '2026-10-30',
                'author' => 'ICONHOD Team',
                'excerpt' => 'From hidden pantries to warm-white palettes, five ideas that make a kitchen easier to cook in and lovelier to look at.',
                'body' => '<p>The kitchen is the busiest room in most Kenyan homes. These five ideas help it work harder and look better.</p><h2>1. Plan around the work triangle</h2><p>Keep the sink, cooker and fridge close enough to move between easily, without anyone getting in the way.</p><h2>2. Go full height</h2><p>Cabinets that reach the ceiling give you more storage and stop dust collecting on top.</p><h2>3. Add a hidden pantry</h2><p>A tall pull-out or a separate pantry keeps dry goods, gas cylinders and appliances out of sight.</p><h2>4. Choose worktops that last</h2><p>Quartz and granite resist heat, stains and scratches, which matters in a kitchen that is used every day.</p><h2>5. Layer your lighting</h2><p>Combine ceiling lights with under-cabinet strips and a statement pendant over the island.</p>',
            ],
        ];
    }
}
