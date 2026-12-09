<?php

namespace Database\Seeders;

use App\Models\Donate;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $user = User::query()->firstOrCreate(
                ['email' => 'demo-content@cleansea.test'],
                [
                    'name' => 'CleanSea',
                    'surname' => 'Demo User',
                    'password' => Str::random(40),
                ],
            );

            $projects = [
                [
                    'name' => 'CleanSea Global',
                    'target_amount' => 10000000,
                    'progress' => 440,
                    'Region' => 'Global',
                    'Country' => 'Global',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Bangkok River Cleanup',
                    'target_amount' => 50000,
                    'progress' => 30,
                    'region' => 'Asia',
                    'country' => 'Thailand',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Philippines Mangrove Restoration',
                    'target_amount' => 40000,
                    'progress' => 65,
                    'region' => 'Asia',
                    'country' => 'Philippines',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Montego Bay Coastal Cleanup',
                    'target_amount' => 25000,
                    'progress' => 100,
                    'region' => 'Caribbean',
                    'country' => 'Jamaica',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Bali Beach Plastic Recovery',
                    'target_amount' => 35000,
                    'progress' => 45,
                    'region' => 'Asia',
                    'country' => 'Indonesia',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Mekong Delta Waste Barriers',
                    'target_amount' => 60000,
                    'progress' => 0,
                    'region' => 'Asia',
                    'country' => 'Vietnam',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Mumbai Mangrove Revival',
                    'target_amount' => 45000,
                    'progress' => 80,
                    'region' => 'Asia',
                    'country' => 'India',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Lagos Lagoon Cleanup',
                    'target_amount' => 55000,
                    'progress' => 20,
                    'region' => 'Africa',
                    'country' => 'Nigeria',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Watamu Coral Reef Restoration',
                    'target_amount' => 70000,
                    'progress' => 100,
                    'region' => 'Africa',
                    'country' => 'Kenya',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Cape Town Kelp Forest Protection',
                    'target_amount' => 38000,
                    'progress' => 0,
                    'region' => 'Africa',
                    'country' => 'South Africa',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Santo Domingo River Interceptors',
                    'target_amount' => 48000,
                    'progress' => 55,
                    'region' => 'Caribbean',
                    'country' => 'Dominican Republic',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Guanabara Bay Cleanup',
                    'target_amount' => 90000,
                    'progress' => 35,
                    'region' => 'South America',
                    'country' => 'Brazil',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Guayaquil Estuary Restoration',
                    'target_amount' => 32000,
                    'progress' => 100,
                    'region' => 'South America',
                    'country' => 'Ecuador',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Roatán Reef Debris Removal',
                    'target_amount' => 28000,
                    'progress' => 70,
                    'region' => 'Central America',
                    'country' => 'Honduras',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Rotterdam Harbour Litter Traps',
                    'target_amount' => 42000,
                    'progress' => 0,
                    'region' => 'Europe',
                    'country' => 'Netherlands',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Fiji Shoreline Protection',
                    'target_amount' => 30000,
                    'progress' => 100,
                    'region' => 'Oceania',
                    'country' => 'Fiji',
                    'status' => 'Completed',
                ],
            ];

            $projectIds = [];

            foreach ($projects as $project) {
                $projectName = $project['name'];
                unset($project['name']);

                $projectIds[$projectName] = $this->upsertRecord(
                    'projects',
                    ['name' => $projectName],
                    $project,
                );
            }

            $articles = [
                [
                    'title' => 'New River Barriers Stop Plastic in Bangkok',
                    'project' => 'Bangkok River Cleanup',
                    'summary' => 'Floating barriers stop plastic in the Chao Phraya River before it reaches the sea.',
                    'text' => "CleanSea volunteers have installed a series of floating barriers across key stretches of the Chao Phraya River. The barriers use the natural current to guide plastic waste toward collection points, where it can be lifted out of the water before it drifts toward the river mouth and into the sea.\n\n"
                        . "Every day, the collected waste is brought ashore and sorted by hand. Bottles, food packaging and fishing gear are separated, cleaned and, where possible, sent to local recycling partners. Material that cannot be recycled is disposed of safely so it does not end up back in the water.\n\n"
                        . "The project also involves the communities living along the river. Local residents help maintain the barriers, and workshops teach families and shop owners how to reduce single-use plastic and dispose of waste properly. By stopping plastic at the source, the team hopes to protect marine life downstream and keep the river healthier for the people who depend on it.\n\n"
                        . "In the coming months, CleanSea plans to add more barriers in the busiest areas and to share the results openly, so supporters can see exactly how much plastic is being removed.",
                    'image_path' => 'images/update-header8.png',
                ],
                [
                    'title' => 'Mangrove Restoration Underway in the Philippines',
                    'project' => 'Philippines Mangrove Restoration',
                    'summary' => 'Local volunteers restore mangroves and remove plastic from the coast.',
                    'text' => "Along the coast of the Philippines, local volunteers are working to bring damaged mangrove forests back to life. Mangroves protect the shoreline from storms and erosion, store large amounts of carbon and provide shelter for young fish, crabs and other marine life, but years of pollution have left many areas struggling.\n\n"
                        . "The first step is clearing the plastic. Volunteers wade through the shallows to remove bottles, bags and tangled fishing line from the mangrove roots, where waste easily becomes trapped. Once an area is clean, the team plants new mangrove seedlings and marks them so they can be monitored as they grow.\n\n"
                        . "Local fishing families play a central role in the project. They know the coastline best, and many of them have joined the planting and monitoring teams. Healthy mangroves mean healthier fish stocks, which supports both the ocean and the livelihoods of the people who rely on it.\n\n"
                        . "The next phase will expand the planting zone and add regular cleanup days, so the restored mangroves stay free of plastic as they mature.",
                    'image_path' => 'images/update-header1.png',
                ],
                [
                    'title' => 'Coastal Cleanup Reaches Montego Bay',
                    'project' => 'Montego Bay Coastal Cleanup',
                    'summary' => "Cleanup teams work together to protect Montego Bay's shoreline.",
                    'text' => "Cleanup teams have completed a large-scale effort along the shoreline of Montego Bay, removing discarded packaging, bottles and other debris that had built up on the beaches and in the surrounding waters. The work was carried out over several weeks and brought together volunteers, local organisations and nearby residents.\n\n"
                        . "Everything collected was sorted on site. Recyclable materials were separated and sent for processing, while the remaining waste was taken to proper disposal facilities. Keeping a record of what was found also helps the team understand where most of the litter comes from and how to prevent it in the future.\n\n"
                        . "Just as important as the cleanup itself was the work with the local community. Schools and neighbourhood groups joined in, and information sessions explained how everyday habits, such as choosing reusable items and disposing of waste correctly, can keep the coast clean for the long term.\n\n"
                        . "With the project now completed, the shoreline is cleaner, and local partners will continue to look after it using the tools and knowledge developed during the cleanup.",
                    'image_path' => 'images/update-header3.png',
                ],
                [
                    'title' => 'Bali Beaches Get a Plastic Recovery Team',
                    'project' => 'Bali Beach Plastic Recovery',
                    'summary' => 'Daily beach patrols are pulling tonnes of plastic off the shores of Bali.',
                    'text' => "On the west coast of Bali, CleanSea volunteers and local partners have started daily patrols to collect plastic that washes ashore with the tides. During the rainy season in particular, huge amounts of waste arrive overnight, and the team works to clear it before it can be pulled back into the sea.\n\n"
                        . "Everything collected is weighed, sorted and logged. Recyclable plastics go to local processing partners, while the rest is taken to proper disposal sites. The data helps the team learn which items appear most often and where they probably come from.\n\n"
                        . "Hotels, surf schools and village groups have joined the effort, and school visits teach children how plastic reaches the ocean. The next step is to set up permanent collection points along the busiest beaches.",
                    'image_path' => 'images/update-header2.png',
                ],
                [
                    'title' => 'Mekong Delta Barrier Project Gets Ready to Launch',
                    'project' => 'Mekong Delta Waste Barriers',
                    'summary' => 'Planning is complete for waste barriers that will stop plastic in the Mekong Delta.',
                    'text' => "The Mekong Delta carries a large share of the plastic that reaches the South China Sea, and CleanSea is now preparing to tackle it at the source. After months of surveys, the team has identified the river channels where waste builds up most, and where barriers can be placed without blocking boat traffic.\n\n"
                        . "Local fishing communities have been closely involved in the planning. Their knowledge of currents, tides and seasonal changes helps decide where the barriers will work best, and many families will take part in running and maintaining them.\n\n"
                        . "Fundraising is still at the start, but the design work is finished and the first locations are agreed. Once the first barriers go in, the team will publish regular updates on how much waste is being collected.",
                    'image_path' => 'images/update-header4.png',
                ],
                [
                    'title' => 'Mumbai Mangroves Are Making a Comeback',
                    'project' => 'Mumbai Mangrove Revival',
                    'summary' => 'Thousands of new mangrove seedlings are growing along the Mumbai coastline.',
                    'text' => "Mangroves along the Mumbai coast have suffered for years from pollution and development, but the restoration project is showing clear results. Thousands of seedlings have now been planted, and survival rates are higher than the team expected.\n\n"
                        . "Before planting, volunteers clear plastic and other debris from the mud flats, because waste can smother young roots and stop the trees from taking hold. Community groups then help to monitor each planting zone, checking growth and replacing seedlings that did not survive.\n\n"
                        . "Healthy mangroves protect the city from storm surges and give young fish a safe place to grow. With the project more than three-quarters funded, the team plans to extend the planting area further along the coast next season.",
                    'image_path' => 'images/update-header5.png',
                ],
                [
                    'title' => 'Lagos Lagoon Cleanup Is Gaining Momentum',
                    'project' => 'Lagos Lagoon Cleanup',
                    'summary' => 'Boats and volunteers are clearing floating waste from the Lagos Lagoon.',
                    'text' => "Lagos Lagoon is a lifeline for the city, supporting fishing, transport and trade, but plastic waste has built up in many of its channels. CleanSea has now started cleanup runs with small collection boats that reach the places larger vessels cannot.\n\n"
                        . "Crews remove floating waste from the surface, and volunteers on shore clear the banks where litter collects after heavy rain. Collected plastic is sorted at a local site, and the team is working with recycling businesses to give the material a second life.\n\n"
                        . "Local leaders and market traders are also part of the project, helping to spread the message about proper waste disposal. The next phase will add more boats and extend the cleanup to the busiest drainage outlets.",
                    'image_path' => 'images/update-header6.png',
                ],
                [
                    'title' => 'Watamu Coral Reef Is Restored and Thriving',
                    'project' => 'Watamu Coral Reef Restoration',
                    'summary' => 'The Watamu reef restoration is complete, with new coral growing and fish returning.',
                    'text' => "After several years of work, the Watamu Coral Reef Restoration project has reached its goal. Damaged sections of the reef have been cleared of debris and lost fishing gear, and thousands of coral fragments have been attached to the seabed, where they are now growing.\n\n"
                        . "Marine biologists report that fish and other sea life are returning to the restored areas. Local divers and fishermen were trained to monitor the reef, and they will keep checking its health long after the project has finished.\n\n"
                        . "The success is thanks to the combined efforts of the Watamu community, local conservation groups and CleanSea supporters. The lessons learned will be used to guide similar reef projects in other parts of the world.",
                    'image_path' => 'images/update-header7.png',
                ],
                [
                    'title' => 'Cape Town Prepares to Protect Its Kelp Forests',
                    'project' => 'Cape Town Kelp Forest Protection',
                    'summary' => 'Surveys begin for a project to protect the kelp forests off Cape Town.',
                    'text' => "The cold waters off Cape Town are home to dense kelp forests that shelter a remarkable range of marine life. Plastic and lost fishing gear threaten these underwater habitats, and CleanSea is getting ready to protect them.\n\n"
                        . "The first stage is a detailed survey. Divers will map the forests, record where debris is tangled in the kelp and work out which areas need attention first. Local universities and diving clubs have offered to help with the surveys.\n\n"
                        . "The cleanup dives will begin once funding is secured. The aim is to clear the worst-affected areas and set up regular monitoring dives, so the forests stay healthy for years to come.",
                    'image_path' => 'images/update-header1.png',
                ],
                [
                    'title' => 'River Interceptors Take Shape in Santo Domingo',
                    'project' => 'Santo Domingo River Interceptors',
                    'summary' => 'New interceptors are catching plastic in Santo Domingo before it reaches the Caribbean.',
                    'text' => "Rivers running through Santo Domingo carry plastic from the city to the Caribbean Sea, especially after heavy rain. CleanSea has now installed the first river interceptors, which use the current to guide waste into a collection area.\n\n"
                        . "A local team empties the interceptors every day and sorts what has been collected. Early results show a large amount of plastic being stopped, including bottles, food wrappers and bags that would otherwise have ended up in the sea.\n\n"
                        . "More than half of the funding has been raised, which will pay for additional interceptors at other points along the river. Neighbourhood groups are also running awareness campaigns to cut down the waste that enters the river in the first place.",
                    'image_path' => 'images/update-header2.png',
                ],
                [
                    'title' => 'Guanabara Bay Cleanup Makes Steady Progress',
                    'project' => 'Guanabara Bay Cleanup',
                    'summary' => 'Cleanup crews are removing waste from the shores and waters of Guanabara Bay.',
                    'text' => "Guanabara Bay is one of the most recognisable stretches of water in Brazil, and for decades it has struggled with pollution. The CleanSea project has now removed a significant amount of floating and shoreline waste, with crews working on both the water and the beaches.\n\n"
                        . "Fishing communities around the bay are an important part of the effort. Many fishermen help to collect waste during their regular trips, and they receive training and support from the project in return.\n\n"
                        . "This is a large and long-term project, and about a third of the goal has been reached. The next stage will focus on the river mouths that feed into the bay, where much of the plastic first enters the water.",
                    'image_path' => 'images/update-header3.png',
                ],
                [
                    'title' => 'Guayaquil Estuary Restoration Is Complete',
                    'project' => 'Guayaquil Estuary Restoration',
                    'summary' => 'The Guayaquil estuary has been cleaned and replanted, and the project is complete.',
                    'text' => "The Guayaquil Estuary Restoration project has been completed. Over the course of the project, volunteers removed waste from the estuary banks and replanted areas of mangrove that had been damaged by pollution and erosion.\n\n"
                        . "Local residents played a major role, from the first cleanup days to the planting of new trees. Many of them have now been trained to look after the restored areas and to report new waste problems early.\n\n"
                        . "The estuary is cleaner, birdlife has returned to the mangroves and local fishermen are noticing healthier catches. CleanSea thanks everyone who supported the project and made the restoration possible.",
                    'image_path' => 'images/update-header4.png',
                ],
                [
                    'title' => 'Debris Removal Continues on the Roatán Reef',
                    'project' => 'Roatán Reef Debris Removal',
                    'summary' => 'Divers are clearing lost fishing gear and plastic from the reefs around Roatán.',
                    'text' => "The reefs around Roatán are part of one of the largest barrier reef systems in the world, but lost fishing nets, lines and plastic waste put them under constant pressure. CleanSea dive teams are working carefully to remove this debris without damaging the coral.\n\n"
                        . "Each dive is planned in advance, and trained divers cut away tangled gear by hand. The material is brought ashore, sorted and, where possible, recycled. Local dive shops have joined in by organising regular cleanup dives for visitors.\n\n"
                        . "With about 70 percent of the funding in place, the team plans to cover the remaining reef sites and to set up a reporting system, so divers and boat operators can flag new debris quickly.",
                    'image_path' => 'images/update-header5.png',
                ],
                [
                    'title' => 'Litter Traps Planned for Rotterdam Harbour',
                    'project' => 'Rotterdam Harbour Litter Traps',
                    'summary' => 'CleanSea is preparing litter traps to stop waste in the Rotterdam harbour.',
                    'text' => "Europe's largest port handles an enormous amount of shipping, and litter from the city and surrounding waterways often ends up in the harbour. CleanSea is now preparing to install litter traps that will catch floating waste before it moves into the North Sea.\n\n"
                        . "The team has been working with the port authority and local environmental groups to choose locations that fit around busy shipping lanes. The traps will be emptied regularly, and the waste will be sorted and recycled whenever possible.\n\n"
                        . "Fundraising has just begun. Once the first traps are in place, schools and local companies will be invited to join cleanup days along the harbour edge and to follow the results.",
                    'image_path' => 'images/update-header6.png',
                ],
                [
                    'title' => 'Fiji Shoreline Protection Project Succeeds',
                    'project' => 'Fiji Shoreline Protection',
                    'summary' => 'Fiji village shorelines are cleaner and better protected after a successful project.',
                    'text' => "The Fiji Shoreline Protection project has been completed after months of work with coastal villages. Volunteers cleared plastic and debris from the beaches and planted native vegetation along the shoreline, which helps to hold the sand in place and reduces erosion.\n\n"
                        . "Village leaders organised regular community cleanup days, and young people were trained to monitor the shoreline and record any new waste. Their reports will help the villages to keep their coast clean after the project has ended.\n\n"
                        . "The shoreline is now healthier and better able to cope with storms and rising seas. CleanSea thanks everyone who took part, and the approach used in Fiji will be shared with other island communities.",
                    'image_path' => 'images/update-header7.png',
                ],
            ];

            foreach ($articles as $article) {
                $projectName = $article['project'];
                $imagePath = $article['image_path'];
                unset($article['project']);
                unset($article['image_path']);

                $articleId = $this->upsertRecord(
                    'articles',
                    ['title' => $article['title']],
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        'summary' => $article['summary'],
                        'text' => $article['text'],
                        'image_path' => $imagePath,
                    ],
                );

                $imageId = DB::table('images')->where('image_path', $imagePath)->value('id');

                if ($imageId === null) {
                    $imageId = DB::table('images')->insertGetId(['image_path' => $imagePath]);
                }

                DB::table('images_articles')->updateOrInsert([
                    'article_id' => $articleId,
                    'image_id' => $imageId,
                ], []);
            }

            $donations = [
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 2500,
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 1000,
                    'status' => 'Pending',
                    'monthly' => true,
                ],
                [
                    'project' => 'Philippines Mangrove Restoration',
                    'amount' => 5000,
                    'status' => 'Fulfilled',
                    'monthly' => true,
                ],
                [
                    'project' => 'Montego Bay Coastal Cleanup',
                    'amount' => 1500,
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
            ];

            foreach ($donations as $donation) {
                $projectName = $donation['project'];
                unset($donation['project']);

                $isPaidMonthly = $donation['monthly'] && $donation['status'] === 'Fulfilled';

                $this->upsertRecord(
                    'donations',
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        ...$donation,
                    ],
                    [
                        'next_payment' => $isPaidMonthly ? Donate::nextPaymentDate(now())->toDateString() : null,
                    ],
                );
            }
        });
    }

    /**
     * Insert a seed record or update the matching record without changing its creation timestamp.
     *
     * @param  array<string, int|string|bool>  $identity
     * @param  array<string, int|string|bool|null>  $values
     */
    private function upsertRecord(string $table, array $identity, array $values): int
    {
        $query = DB::table($table)->where($identity);
        $existing = $query->first();

        if ($existing !== null) {
            $query->update([
                ...$values,
                'updated_at' => now(),
            ]);

            return (int) $existing->id;
        }

        return (int) DB::table($table)->insertGetId([
            ...$identity,
            ...$values,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
