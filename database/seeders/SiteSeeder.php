<?php

namespace Database\Seeders;

use App\Models\SiteEvent;
use App\Models\SiteReview;
use App\Models\SiteService;
use App\Models\SiteSetting;
use App\Support\SiteMedia;
use Illuminate\Database\Seeder;

/**
 * Demo content for the public website: page texts, services, previous events with
 * photos, and reviews. Safe to run again: it only fills in what is missing and never
 * overwrites or duplicates anything you have already edited.
 *
 *   php artisan db:seed --class=SiteSeeder
 *
 * The images are simple placeholders: replace them with your own photos in
 * Website > Page content and Website > Previous events.
 */
class SiteSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::seedDefaults();

        foreach ([['hero', 'image', 'hero.jpg'], ['about', 'image', 'about.jpg']] as [$group, $key, $file]) {
            if (! SiteSetting::get($group, $key)) {
                SiteSetting::put($group, $key, SiteMedia::copyDemo($file));
            }
        }

        $this->services();
        $events = $this->events();
        $this->reviews($events);
    }

    private function services(): void
    {
        if (SiteService::query()->exists()) {
            return;
        }

        $services = [
            ['💍', 'Wedding planning', 'Complete planning for your big day, from the first idea to the last dance.', "We handle the venue, schedule, vendors and guest flow, so you and your family can be present for every ritual and every photograph.\n\nYou get one planner, a clear timeline and a team on the ground on the day."],
            ['🏢', 'Corporate events', 'Conferences, launches, offsites and annual days that run on time.', "Product launches, team offsites, award nights and conferences. We take care of the agenda, speakers, stage, sound, registration and guest hospitality.\n\nYour team stays focused on the message, not the logistics."],
            ['🎂', 'Birthdays and anniversaries', 'Warm, personal celebrations for every milestone.', "From a first birthday to a 50th anniversary, we design the theme, decor, entertainment and menu around the person being celebrated."],
            ['🌸', 'Decor and floral design', 'Stages, entrances and tables styled to match your theme.', "Our designers create mood boards first, so you see the look before anything is built. Fresh flowers, lighting, draping and props, all coordinated."],
            ['🍽️', 'Catering coordination', 'Menus, tastings and service that your guests will talk about.', "We shortlist caterers, arrange tastings and manage service on the day, including live counters, dietary needs and timing."],
            ['🎶', 'Entertainment and photography', 'Music, hosts, photographers and videographers you can trust.', "Live bands, DJs, anchors, photographers and videographers, chosen to suit your event and your guests."],
        ];

        foreach ($services as $i => [$icon, $title, $summary, $description]) {
            SiteService::query()->create([
                'title' => $title,
                'summary' => $summary,
                'description' => $description,
                'icon' => $icon,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    /** @return array<string, SiteEvent> */
    private function events(): array
    {
        if (SiteEvent::query()->exists()) {
            return SiteEvent::query()->get()->keyBy('slug')->all();
        }

        $definitions = [
            'wedding' => [
                'title' => 'The Menon–Nair Wedding',
                'type' => 'Wedding',
                'date' => '2026-02-14',
                'location' => 'Kochi',
                'summary' => 'A three-day celebration for 600 guests, with a lakeside reception.',
                'description' => "Priya and Arjun wanted traditional ceremonies with a modern reception. We planned three days of events: the haldi, the wedding and a lakeside reception for 600 guests.\n\nEvery ritual started on time, and the family told us they actually got to enjoy it.",
                'captions' => ['Mandap at sunrise', 'Reception lighting', 'First dance'],
            ],
            'corporate' => [
                'title' => 'TechNova Annual Summit',
                'type' => 'Corporate event',
                'date' => '2026-03-20',
                'location' => 'Bengaluru',
                'summary' => 'Two-day conference for 450 attendees with keynotes and an awards night.',
                'description' => "A two-day summit with three tracks, 18 speakers and an awards dinner. We managed registration, stage design, AV and hospitality.\n\nThe schedule ran within five minutes of plan across both days.",
                'captions' => ['Main stage', 'Networking evening', 'Awards night'],
            ],
            'anniversary' => [
                'title' => 'Meera and Ravi, 25 years together',
                'type' => 'Anniversary',
                'date' => '2026-06-08',
                'location' => 'Chennai',
                'summary' => 'An intimate silver-jubilee dinner for 120 family and friends.',
                'description' => "A silver-jubilee dinner in a garden venue, with a photo wall telling 25 years of the couple's story and a surprise video message from their children.",
                'captions' => ['Garden setting', 'The photo wall', 'Toast to 25 years'],
            ],
            'birthday' => [
                'title' => "Aarav's Jungle Birthday Bash",
                'type' => 'Birthday',
                'date' => '2026-09-12',
                'location' => 'Coimbatore',
                'summary' => 'A first-birthday party with a jungle theme, games and a story corner.',
                'description' => "A jungle-themed first birthday for 80 guests: animal-print decor, a soft-play corner for the little ones and a puppet show.",
                'captions' => ['Entrance', 'Soft-play corner', 'Cake table'],
            ],
        ];

        $events = [];
        $order = 0;

        foreach ($definitions as $key => $d) {
            $event = SiteEvent::query()->create([
                'title' => $d['title'],
                'type' => $d['type'],
                'event_date' => $d['date'],
                'location' => $d['location'],
                'summary' => $d['summary'],
                'description' => $d['description'],
                'cover' => SiteMedia::copyDemo($key.'-cover.jpg', 'events'),
                'sort_order' => ++$order,
                'is_active' => true,
            ]);

            foreach ($d['captions'] as $i => $caption) {
                $event->photos()->create([
                    'image' => SiteMedia::copyDemo($key.'-'.($i + 1).'.jpg', 'events'),
                    'caption' => $caption,
                    'sort_order' => $i + 1,
                ]);
            }

            $events[$key] = $event;
        }

        return $events;
    }

    /** @param  array<string, SiteEvent>  $events */
    private function reviews(array $events): void
    {
        if (SiteReview::query()->exists()) {
            return;
        }

        $first = fn (string $key) => ($events[$key] ?? null)?->id;

        $reviews = [
            ['Priya and Arjun Menon', 'Wedding, Kochi', 5, 'We did not have to worry about a single thing. The team was calm, kind and always one step ahead. Our parents are still talking about the reception.', $first('wedding'), true],
            ['Rahul Sharma', 'Head of Operations, TechNova', 5, 'Four hundred and fifty people, two days, and not one hiccup. Festiva handled everything from registration to the awards night.', $first('corporate'), true],
            ['Meera Iyer', 'Anniversary, Chennai', 5, 'The photo wall made everyone emotional, in the best way. Thoughtful planning and a warm team.', $first('anniversary'), true],
            ['Divya Raman', 'Birthday, Coimbatore', 4, 'Aarav and all the little guests had a wonderful time. The soft-play corner was a great idea.', $first('birthday'), false],
            ['Suresh Kumar', 'Alumni meet organiser', 5, 'We gave them a rough idea and a deadline, and they delivered a lovely evening for 200 people.', null, false],
            ['Ananya Das', 'Engagement party', 5, 'Honest advice, fair decisions and beautiful decor. I would recommend them to anyone planning an event.', null, false],
        ];

        foreach ($reviews as $i => [$name, $role, $rating, $comment, $eventId, $featured]) {
            SiteReview::query()->create([
                'name' => $name,
                'role' => $role,
                'rating' => $rating,
                'comment' => $comment,
                'site_event_id' => $eventId,
                'is_featured' => $featured,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
