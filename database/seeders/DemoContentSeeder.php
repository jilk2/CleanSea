<?php

namespace Database\Seeders;

use App\Models\Donate;
use App\Models\User;
use Carbon\CarbonInterface;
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

            /*
             * Ten countries spread over the regions, each with 2 to 4 projects.
             * Every country keeps at least one project in progress, so its fish in FishSeeder can always be unlocked.
             */
            $projects = [
                ['name' => 'CleanSea Global', 'target_amount' => 10000000, 'progress' => 440, 'region' => 'Global', 'country' => 'Global', 'status' => 'In Progress'],

                // Asia
                ['name' => 'Bangkok River Cleanup', 'target_amount' => 50000, 'progress' => 30, 'region' => 'Asia', 'country' => 'Thailand', 'status' => 'In Progress'],
                ['name' => 'Phuket Coral Reef Cleanup', 'target_amount' => 36000, 'progress' => 25, 'region' => 'Asia', 'country' => 'Thailand', 'status' => 'In Progress'],
                ['name' => 'Krabi Mangrove Cleanup', 'target_amount' => 22000, 'progress' => 100, 'region' => 'Asia', 'country' => 'Thailand', 'status' => 'Completed'],
                ['name' => 'Mumbai Mangrove Revival', 'target_amount' => 45000, 'progress' => 80, 'region' => 'Asia', 'country' => 'India', 'status' => 'In Progress'],
                ['name' => 'Chennai Marina Beach Cleanup', 'target_amount' => 30000, 'progress' => 55, 'region' => 'Asia', 'country' => 'India', 'status' => 'In Progress'],
                ['name' => 'Kolkata Hooghly River Barriers', 'target_amount' => 65000, 'progress' => 10, 'region' => 'Asia', 'country' => 'India', 'status' => 'In Progress'],
                ['name' => 'Bali Beach Plastic Recovery', 'target_amount' => 35000, 'progress' => 45, 'region' => 'Asia', 'country' => 'Indonesia', 'status' => 'In Progress'],
                ['name' => 'Citarum River Cleanup', 'target_amount' => 120000, 'progress' => 40, 'region' => 'Asia', 'country' => 'Indonesia', 'status' => 'In Progress'],
                ['name' => 'Jakarta Bay Waste Interceptors', 'target_amount' => 80000, 'progress' => 15, 'region' => 'Asia', 'country' => 'Indonesia', 'status' => 'In Progress'],
                ['name' => 'Komodo Reef Ghost Net Removal', 'target_amount' => 26000, 'progress' => 100, 'region' => 'Asia', 'country' => 'Indonesia', 'status' => 'Completed'],

                // South America
                ['name' => 'Guanabara Bay Cleanup', 'target_amount' => 90000, 'progress' => 35, 'region' => 'South America', 'country' => 'Brazil', 'status' => 'In Progress'],
                ['name' => 'Manaus Rio Negro Cleanup', 'target_amount' => 70000, 'progress' => 20, 'region' => 'South America', 'country' => 'Brazil', 'status' => 'In Progress'],
                ['name' => 'Fernando de Noronha Beach Protection', 'target_amount' => 18000, 'progress' => 100, 'region' => 'South America', 'country' => 'Brazil', 'status' => 'Completed'],
                ['name' => 'Guayaquil Estuary Restoration', 'target_amount' => 32000, 'progress' => 100, 'region' => 'South America', 'country' => 'Ecuador', 'status' => 'Completed'],
                ['name' => 'Galápagos Shoreline Cleanup', 'target_amount' => 40000, 'progress' => 60, 'region' => 'South America', 'country' => 'Ecuador', 'status' => 'In Progress'],

                // Caribbean
                ['name' => 'Montego Bay Coastal Cleanup', 'target_amount' => 25000, 'progress' => 100, 'region' => 'Caribbean', 'country' => 'Jamaica', 'status' => 'Completed'],
                ['name' => 'Kingston Harbour Gully Interceptors', 'target_amount' => 48000, 'progress' => 50, 'region' => 'Caribbean', 'country' => 'Jamaica', 'status' => 'In Progress'],

                // Central America
                ['name' => 'Roatán Reef Debris Removal', 'target_amount' => 28000, 'progress' => 70, 'region' => 'Central America', 'country' => 'Honduras', 'status' => 'In Progress'],
                ['name' => 'Motagua River Waste Barrier', 'target_amount' => 60000, 'progress' => 15, 'region' => 'Central America', 'country' => 'Honduras', 'status' => 'In Progress'],

                // Europe
                ['name' => 'Rotterdam Harbour Litter Traps', 'target_amount' => 42000, 'progress' => 0, 'region' => 'Europe', 'country' => 'Netherlands', 'status' => 'In Progress'],
                ['name' => 'Amsterdam Canal Plastic Fishing', 'target_amount' => 15000, 'progress' => 65, 'region' => 'Europe', 'country' => 'Netherlands', 'status' => 'In Progress'],
                ['name' => 'Wadden Sea Beach Cleanup', 'target_amount' => 20000, 'progress' => 100, 'region' => 'Europe', 'country' => 'Netherlands', 'status' => 'Completed'],

                // Africa
                ['name' => 'Cape Town Kelp Forest Protection', 'target_amount' => 38000, 'progress' => 0, 'region' => 'Africa', 'country' => 'South Africa', 'status' => 'In Progress'],
                ['name' => 'Durban Harbour Litter Booms', 'target_amount' => 55000, 'progress' => 40, 'region' => 'Africa', 'country' => 'South Africa', 'status' => 'In Progress'],
                ['name' => 'Jukskei River Cleanup', 'target_amount' => 24000, 'progress' => 100, 'region' => 'Africa', 'country' => 'South Africa', 'status' => 'Completed'],

                // Oceania
                ['name' => 'Fiji Shoreline Protection', 'target_amount' => 30000, 'progress' => 100, 'region' => 'Oceania', 'country' => 'Fiji', 'status' => 'Completed'],
                ['name' => 'Suva Harbour Cleanup', 'target_amount' => 34000, 'progress' => 30, 'region' => 'Oceania', 'country' => 'Fiji', 'status' => 'In Progress'],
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
                        ."Every day, the collected waste is brought ashore and sorted by hand. Bottles, food packaging and fishing gear are separated, cleaned and, where possible, sent to local recycling partners. Material that cannot be recycled is disposed of safely so it does not end up back in the water.\n\n"
                        ."The project also involves the communities living along the river. Local residents help maintain the barriers, and workshops teach families and shop owners how to reduce single-use plastic and dispose of waste properly. By stopping plastic at the source, the team hopes to protect marine life downstream and keep the river healthier for the people who depend on it.\n\n"
                        .'In the coming months, CleanSea plans to add more barriers in the busiest areas and to share the results openly, so supporters can see exactly how much plastic is being removed.',
                    'image_path' => 'images/update-header8.png',
                ],
                [
                    'title' => 'Coastal Cleanup Reaches Montego Bay',
                    'project' => 'Montego Bay Coastal Cleanup',
                    'summary' => "Cleanup teams work together to protect Montego Bay's shoreline.",
                    'text' => "Cleanup teams have completed a large-scale effort along the shoreline of Montego Bay, removing discarded packaging, bottles and other debris that had built up on the beaches and in the surrounding waters. The work was carried out over several weeks and brought together volunteers, local organisations and nearby residents.\n\n"
                        ."Everything collected was sorted on site. Recyclable materials were separated and sent for processing, while the remaining waste was taken to proper disposal facilities. Keeping a record of what was found also helps the team understand where most of the litter comes from and how to prevent it in the future.\n\n"
                        ."Just as important as the cleanup itself was the work with the local community. Schools and neighbourhood groups joined in, and information sessions explained how everyday habits, such as choosing reusable items and disposing of waste correctly, can keep the coast clean for the long term.\n\n"
                        .'With the project now completed, the shoreline is cleaner, and local partners will continue to look after it using the tools and knowledge developed during the cleanup.',
                    'image_path' => 'images/update-header3.png',
                ],
                [
                    'title' => 'Bali Beaches Get a Plastic Recovery Team',
                    'project' => 'Bali Beach Plastic Recovery',
                    'summary' => 'Daily beach patrols are pulling tonnes of plastic off the shores of Bali.',
                    'text' => "On the west coast of Bali, CleanSea volunteers and local partners have started daily patrols to collect plastic that washes ashore with the tides. During the rainy season in particular, huge amounts of waste arrive overnight, and the team works to clear it before it can be pulled back into the sea.\n\n"
                        ."Everything collected is weighed, sorted and logged. Recyclable plastics go to local processing partners, while the rest is taken to proper disposal sites. The data helps the team learn which items appear most often and where they probably come from.\n\n"
                        .'Hotels, surf schools and village groups have joined the effort, and school visits teach children how plastic reaches the ocean. The next step is to set up permanent collection points along the busiest beaches.',
                    'image_path' => 'images/update-header2.png',
                ],
                [
                    'title' => 'Mumbai Mangroves Are Making a Comeback',
                    'project' => 'Mumbai Mangrove Revival',
                    'summary' => 'Thousands of new mangrove seedlings are growing along the Mumbai coastline.',
                    'text' => "Mangroves along the Mumbai coast have suffered for years from pollution and development, but the restoration project is showing clear results. Thousands of seedlings have now been planted, and survival rates are higher than the team expected.\n\n"
                        ."Before planting, volunteers clear plastic and other debris from the mud flats, because waste can smother young roots and stop the trees from taking hold. Community groups then help to monitor each planting zone, checking growth and replacing seedlings that did not survive.\n\n"
                        .'Healthy mangroves protect the city from storm surges and give young fish a safe place to grow. With the project more than three-quarters funded, the team plans to extend the planting area further along the coast next season.',
                    'image_path' => 'images/update-header5.png',
                ],
                [
                    'title' => 'Cape Town Prepares to Protect Its Kelp Forests',
                    'project' => 'Cape Town Kelp Forest Protection',
                    'summary' => 'Surveys begin for a project to protect the kelp forests off Cape Town.',
                    'text' => "The cold waters off Cape Town are home to dense kelp forests that shelter a remarkable range of marine life. Plastic and lost fishing gear threaten these underwater habitats, and CleanSea is getting ready to protect them.\n\n"
                        ."The first stage is a detailed survey. Divers will map the forests, record where debris is tangled in the kelp and work out which areas need attention first. Local universities and diving clubs have offered to help with the surveys.\n\n"
                        .'The cleanup dives will begin once funding is secured. The aim is to clear the worst-affected areas and set up regular monitoring dives, so the forests stay healthy for years to come.',
                    'image_path' => 'images/update-header1.png',
                ],
                [
                    'title' => 'Guanabara Bay Cleanup Makes Steady Progress',
                    'project' => 'Guanabara Bay Cleanup',
                    'summary' => 'Cleanup crews are removing waste from the shores and waters of Guanabara Bay.',
                    'text' => "Guanabara Bay is one of the most recognisable stretches of water in Brazil, and for decades it has struggled with pollution. The CleanSea project has now removed a significant amount of floating and shoreline waste, with crews working on both the water and the beaches.\n\n"
                        ."Fishing communities around the bay are an important part of the effort. Many fishermen help to collect waste during their regular trips, and they receive training and support from the project in return.\n\n"
                        .'This is a large and long-term project, and about a third of the goal has been reached. The next stage will focus on the river mouths that feed into the bay, where much of the plastic first enters the water.',
                    'image_path' => 'images/update-header3.png',
                ],
                [
                    'title' => 'Guayaquil Estuary Restoration Is Complete',
                    'project' => 'Guayaquil Estuary Restoration',
                    'summary' => 'The Guayaquil estuary has been cleaned and replanted, and the project is complete.',
                    'text' => "The Guayaquil Estuary Restoration project has been completed. Over the course of the project, volunteers removed waste from the estuary banks and replanted areas of mangrove that had been damaged by pollution and erosion.\n\n"
                        ."Local residents played a major role, from the first cleanup days to the planting of new trees. Many of them have now been trained to look after the restored areas and to report new waste problems early.\n\n"
                        .'The estuary is cleaner, birdlife has returned to the mangroves and local fishermen are noticing healthier catches. CleanSea thanks everyone who supported the project and made the restoration possible.',
                    'image_path' => 'images/update-header4.png',
                ],
                [
                    'title' => 'Debris Removal Continues on the Roatán Reef',
                    'project' => 'Roatán Reef Debris Removal',
                    'summary' => 'Divers are clearing lost fishing gear and plastic from the reefs around Roatán.',
                    'text' => "The reefs around Roatán are part of one of the largest barrier reef systems in the world, but lost fishing nets, lines and plastic waste put them under constant pressure. CleanSea dive teams are working carefully to remove this debris without damaging the coral.\n\n"
                        ."Each dive is planned in advance, and trained divers cut away tangled gear by hand. The material is brought ashore, sorted and, where possible, recycled. Local dive shops have joined in by organising regular cleanup dives for visitors.\n\n"
                        .'With about 70 percent of the funding in place, the team plans to cover the remaining reef sites and to set up a reporting system, so divers and boat operators can flag new debris quickly.',
                    'image_path' => 'images/update-header5.png',
                ],
                [
                    'title' => 'Litter Traps Planned for Rotterdam Harbour',
                    'project' => 'Rotterdam Harbour Litter Traps',
                    'summary' => 'CleanSea is preparing litter traps to stop waste in the Rotterdam harbour.',
                    'text' => "Europe's largest port handles an enormous amount of shipping, and litter from the city and surrounding waterways often ends up in the harbour. CleanSea is now preparing to install litter traps that will catch floating waste before it moves into the North Sea.\n\n"
                        ."The team has been working with the port authority and local environmental groups to choose locations that fit around busy shipping lanes. The traps will be emptied regularly, and the waste will be sorted and recycled whenever possible.\n\n"
                        .'Fundraising has just begun. Once the first traps are in place, schools and local companies will be invited to join cleanup days along the harbour edge and to follow the results.',
                    'image_path' => 'images/update-header6.png',
                ],
                [
                    'title' => 'Fiji Shoreline Protection Project Succeeds',
                    'project' => 'Fiji Shoreline Protection',
                    'summary' => 'Fiji village shorelines are cleaner and better protected after a successful project.',
                    'text' => "The Fiji Shoreline Protection project has been completed after months of work with coastal villages. Volunteers cleared plastic and debris from the beaches and planted native vegetation along the shoreline, which helps to hold the sand in place and reduces erosion.\n\n"
                        ."Village leaders organised regular community cleanup days, and young people were trained to monitor the shoreline and record any new waste. Their reports will help the villages to keep their coast clean after the project has ended.\n\n"
                        .'The shoreline is now healthier and better able to cope with storms and rising seas. CleanSea thanks everyone who took part, and the approach used in Fiji will be shared with other island communities.',
                    'image_path' => 'images/update-header7.png',
                ],
                [
                    'title' => 'Bangkok Barriers Pass Their First 100 Tonnes',
                    'project' => 'Bangkok River Cleanup',
                    'summary' => 'The floating barriers on the Chao Phraya have now stopped more than 100 tonnes of plastic.',
                    'text' => "The floating barriers on the Chao Phraya River have reached an important milestone: together they have now stopped more than 100 tonnes of plastic from flowing into the Gulf of Thailand. Most of it is food packaging, plastic bags and bottles that wash into the river from canals and streets after heavy rain.\n\n"
                        ."The rainy season was the real test. River levels rose quickly, and the team adjusted the barriers several times to keep them working without blocking the boats that use the river every day. Local crews worked extra shifts to empty the collection points before they overflowed.\n\n"
                        ."With this result, the project has shown that the barriers work on one of Asia's busiest rivers. The next step is to place two more barriers near the canals that carry the most waste into the Chao Phraya.",
                    'image_path' => 'images/updates/bangkok-chao-phraya.jpg',
                    'days_ago' => 6,
                ],
                [
                    'title' => "Divers Lift Plastic From Phuket's Coral Reefs",
                    'project' => 'Phuket Coral Reef Cleanup',
                    'summary' => 'Volunteer divers are removing plastic and lost fishing gear from the reefs around Phuket.',
                    'text' => "The coral reefs around Phuket attract divers from all over the world, but they also catch plastic bags, bottles and lost fishing nets that drift in with the currents. CleanSea has started regular cleanup dives with local dive schools to remove this waste before it damages the coral.\n\n"
                        ."Every dive follows strict rules. Divers work slowly, cut tangled nets loose by hand and never touch living coral. Everything they bring up is weighed and recorded, so the team can see which reefs need the most attention.\n\n"
                        .'Dive schools are now adding a short cleanup to their regular trips, which means visitors help protect the reefs they came to see. With more funding, the project will train local guides to lead cleanup dives all year round.',
                    'image_path' => 'images/updates/phuket-reef-divers.png',
                    'days_ago' => 41,
                ],
                [
                    'title' => 'Krabi Mangroves Are Clean Again',
                    'project' => 'Krabi Mangrove Cleanup',
                    'summary' => 'The Krabi mangrove cleanup has reached its goal, and the forest is recovering.',
                    'text' => "The mangrove forests along the Krabi coast trap plastic between their roots with every tide. Over the past year, volunteers and local fishermen cleared the worst-affected areas, removing waste that had been building up for years.\n\n"
                        ."With the plastic gone, young mangroves have room to grow again, and crabs and small fish are returning to the cleared channels. Local schools adopted parts of the forest and now visit them regularly to check for new waste.\n\n"
                        .'The project has reached its goal. CleanSea thanks every supporter who made it possible, and the methods used in Krabi will help other mangrove projects in the region.',
                    'image_path' => 'images/updates/krabi-mangroves.jpg',
                    'days_ago' => 75,
                ],
                [
                    'title' => 'Mumbai Students Join the Mangrove Monitoring Team',
                    'project' => 'Mumbai Mangrove Revival',
                    'summary' => 'Secondary school students now help to measure how the new mangroves are growing.',
                    'text' => "The Mumbai Mangrove Revival project has found new helpers: students from schools near the coast. Every month, groups of students visit the planting zones to measure the young trees, count how many have survived and note any new waste that has washed in.\n\n"
                        ."Their measurements go straight into the project's records, which helps the team decide where to plant next. The students also learn how mangroves protect their city from storms and why plastic is such a threat to them.\n\n"
                        .'Several schools have asked to join, and the team is now preparing lessons and field guides so even more students can take part next year.',
                    'image_path' => 'images/updates/mumbai-mangroves.jpg',
                    'days_ago' => 9,
                ],
                [
                    'title' => "Weekend Cleanups Transform Chennai's Marina Beach",
                    'project' => 'Chennai Marina Beach Cleanup',
                    'summary' => 'Every weekend, hundreds of volunteers clear plastic from one of the longest city beaches in the world.',
                    'text' => "Marina Beach in Chennai stretches for kilometres along the Bay of Bengal and is visited by thousands of people every day. Much of the plastic left on the sand ends up in the sea, so CleanSea started weekend cleanups together with local colleges and neighbourhood groups.\n\n"
                        ."Hundreds of volunteers now join every weekend. They collect bottles, wrappers and plastic bags, and sort them on the spot so recyclable material can be sold to local recyclers. The money goes back into gloves, bags and refreshments for the volunteers.\n\n"
                        .'Food stall owners along the beach are also taking part by switching to reusable or paper packaging. The next goal is to place more bins along the beach and keep them emptied every day.',
                    'image_path' => 'images/updates/chennai-marina-beach.jpg',
                    'days_ago' => 33,
                ],
                [
                    'title' => 'Barriers Planned on the Hooghly River in Kolkata',
                    'project' => 'Kolkata Hooghly River Barriers',
                    'summary' => 'CleanSea is preparing floating barriers to stop plastic in the Hooghly River.',
                    'text' => "The Hooghly River flows through the heart of Kolkata before it reaches the Bay of Bengal. Along the way it collects large amounts of plastic from the city, and CleanSea is now preparing to stop that waste with floating barriers.\n\n"
                        ."The team has spent the past months studying the river: where the current is strongest, where waste collects and where barriers can be placed without getting in the way of ferries and fishing boats. River communities shared their knowledge of the tides and the monsoon floods.\n\n"
                        .'The design is ready and the first locations have been chosen. Once enough funding has been raised, the first barriers will be installed and their results shared on this page.',
                    'image_path' => 'images/updates/kolkata-hooghly-river.jpg',
                    'days_ago' => 18,
                ],
                [
                    'title' => 'Bali Beach Patrols Set Up Permanent Collection Points',
                    'project' => 'Bali Beach Plastic Recovery',
                    'summary' => 'Permanent collection points now make it easier to keep the beaches of Bali clean.',
                    'text' => "After months of daily beach patrols, the Bali Beach Plastic Recovery team has opened its first permanent collection points. Each point has separate containers for recyclable plastic and other waste, and local staff empty them every day.\n\n"
                        ."The collection points make it easy for hotels, surf schools and visitors to help. Waste no longer has to be carried off the beach by the patrols, which gives the team more time to clear the areas where plastic washes ashore.\n\n"
                        .'Three collection points are open so far. The team plans to add more along the west coast before the next rainy season.',
                    'image_path' => 'images/updates/bali-beach.jpg',
                    'days_ago' => 4,
                ],
                [
                    'title' => "Taking On One of the World's Most Polluted Rivers",
                    'project' => 'Citarum River Cleanup',
                    'summary' => 'CleanSea has started a cleanup of the Citarum River on the island of Java.',
                    'text' => "The Citarum River on Java provides water for millions of people, but it is also known as one of the most polluted rivers in the world. Plastic waste from homes and factories flows into the river and eventually reaches the Java Sea.\n\n"
                        ."CleanSea crews have started removing floating waste from the river with small boats and nets. At the same time, the team is working with villages along the banks to set up proper waste collection, because stopping plastic before it enters the river is the most effective solution.\n\n"
                        .'This is a long-term project. The first results are promising, and the team will report regularly on how much waste is being removed.',
                    'image_path' => 'images/updates/citarum-river.jpg',
                    'days_ago' => 60,
                ],
                [
                    'title' => 'Citarum Villages Start Their Own Waste Banks',
                    'project' => 'Citarum River Cleanup',
                    'summary' => 'Villages along the Citarum now collect and sell their plastic instead of dumping it in the river.',
                    'text' => "Five villages along the Citarum River have opened their own waste banks. Residents bring their sorted plastic to the waste bank, where it is weighed and recorded. Once the plastic is sold to recyclers, the money goes back to the families who collected it.\n\n"
                        ."The idea is simple: when plastic has value, people keep it out of the river. In the first months, the waste banks have already collected several tonnes of plastic that would otherwise have been dumped.\n\n"
                        .'Village leaders run the waste banks themselves, with training and support from CleanSea. More villages have asked to join, and the team hopes to open ten more waste banks this year.',
                    'image_path' => 'images/updates/plastic-sorting.jpg',
                    'days_ago' => 11,
                ],
                [
                    'title' => 'Interceptors to Guard Jakarta Bay',
                    'project' => 'Jakarta Bay Waste Interceptors',
                    'summary' => 'Waste interceptors will catch plastic in the rivers that flow into Jakarta Bay.',
                    'text' => "Thirteen rivers flow through Jakarta before they reach Jakarta Bay, and together they carry a huge amount of plastic. CleanSea is preparing to place waste interceptors at the mouths of the rivers that carry the most waste.\n\n"
                        ."An interceptor is a floating platform that uses the current to guide plastic onto a conveyor belt, which lifts it into containers. Local workers empty the containers and bring the waste to sorting sites.\n\n"
                        .'Surveys of the rivers have been completed, and talks with the city and port authorities are underway. The first interceptor will be installed as soon as the funding is in place.',
                    'image_path' => 'images/updates/jakarta-bay.jpg',
                    'days_ago' => 26,
                ],
                [
                    'title' => "Komodo's Reefs Are Free of Ghost Nets",
                    'project' => 'Komodo Reef Ghost Net Removal',
                    'summary' => 'Divers have removed the lost fishing nets that were damaging the reefs around Komodo.',
                    'text' => "Lost fishing nets, also called ghost nets, keep catching fish, turtles and coral long after they have been abandoned. Around the islands of Komodo National Park, CleanSea divers have spent the past year finding and removing them.\n\n"
                        ."The work was slow and careful. Divers cut the nets free piece by piece so the coral underneath was not damaged, and local fishermen helped locate nets they had seen while at sea. The recovered nets were cleaned and sent to a company that turns them into new nylon products.\n\n"
                        .'The project has reached its goal. Park rangers and local dive guides will keep watching for new nets, and they now have the training and tools to remove them quickly.',
                    'image_path' => 'images/updates/komodo-reef.jpg',
                    'days_ago' => 90,
                ],
                [
                    'title' => 'Fishermen Lead the Next Phase in Guanabara Bay',
                    'project' => 'Guanabara Bay Cleanup',
                    'summary' => 'Local fishermen now collect floating waste from Guanabara Bay on every trip.',
                    'text' => "The next phase of the Guanabara Bay Cleanup is led by the people who know the bay best: its fishermen. More than fifty fishing boats now carry collection bags and bring back the floating waste they find on every trip.\n\n"
                        ."Fishermen are paid for the waste they collect, which gives them extra income on days when the catch is small. The waste is sorted in the harbour, and recyclable plastic is sold to local recycling cooperatives.\n\n"
                        .'This approach covers far more of the bay than cleanup crews could on their own. The team is now looking at the river mouths that feed the bay, where most of the plastic first enters the water.',
                    'image_path' => 'images/updates/guanabara-bay-fishermen.webp',
                    'days_ago' => 7,
                ],
                [
                    'title' => 'Floating Barriers Head Up the Rio Negro',
                    'project' => 'Manaus Rio Negro Cleanup',
                    'summary' => 'CleanSea is bringing floating barriers to the Rio Negro near Manaus.',
                    'text' => "The Rio Negro meets the Amazon near Manaus, a city of more than two million people. Plastic from the city's streams flows straight into one of the most important river systems on Earth, and CleanSea wants to stop it there.\n\n"
                        ."The project will place floating barriers in the streams, known locally as igarapés, that carry the most waste. Because water levels in the Amazon can change by more than ten metres during the year, the barriers are designed to rise and fall with the river.\n\n"
                        .'Riverside communities are helping to choose the locations and will take part in emptying the barriers. The first barriers are planned for the start of the dry season.',
                    'image_path' => 'images/updates/manaus-rio-negro.jpg',
                    'days_ago' => 38,
                ],
                [
                    'title' => "Fernando de Noronha's Beaches Stay Pristine",
                    'project' => 'Fernando de Noronha Beach Protection',
                    'summary' => 'The beach protection project on Fernando de Noronha has reached its goal.',
                    'text' => "Fernando de Noronha is a protected island group off the coast of Brazil, famous for its turtles, dolphins and clear water. Even here, plastic from the open ocean washes up on the beaches, and CleanSea set out to keep them clean.\n\n"
                        ."Park rangers and island residents organised regular cleanups on the beaches where turtles nest, removing plastic before the nesting season. Collected waste was shipped back to the mainland, because the island has no recycling facilities of its own.\n\n"
                        ."The project has reached its goal, and the cleanup routine is now part of the island's own nature protection plan.",
                    'image_path' => 'images/updates/fernando-de-noronha.jpg',
                    'days_ago' => 82,
                ],
                [
                    'title' => 'Clearing Ocean Plastic From Galápagos Shores',
                    'project' => 'Galápagos Shoreline Cleanup',
                    'summary' => 'Rangers and volunteers are removing plastic that ocean currents bring to the Galápagos Islands.',
                    'text' => "The Galápagos Islands lie almost a thousand kilometres off the coast of Ecuador, yet ocean currents bring plastic from all over the Pacific to their shores. Much of it collects on remote beaches that only rangers can reach.\n\n"
                        ."CleanSea supports national park rangers and local volunteers with boats, equipment and transport, so they can reach these beaches regularly. The collected waste is recorded by type and origin, which helps researchers understand where the plastic comes from.\n\n"
                        .'Every beach that is cleared means a safer home for marine iguanas, sea lions and nesting birds.',
                    'image_path' => 'images/updates/galapagos-shore.avif',
                    'days_ago' => 45,
                ],
                [
                    'title' => 'Galápagos Sea Lions Get Their Beaches Back',
                    'project' => 'Galápagos Shoreline Cleanup',
                    'summary' => 'Cleared beaches on San Cristóbal are once again full of resting sea lions.',
                    'text' => "On San Cristóbal Island, several beaches that were cleared last season are once again full of sea lions resting in the sun. Before the cleanup, plastic and rope on these beaches were a real danger, as young sea lions can get tangled in them.\n\n"
                        ."Rangers now check the cleared beaches every week, so new waste is removed before it can cause harm. Visitors are asked to help by reporting any plastic they see.\n\n"
                        .'The team is now moving on to beaches on the islands of Santa Cruz and Isabela.',
                    'image_path' => 'images/updates/galapagos-sea-lions.jpg',
                    'days_ago' => 5,
                ],
                [
                    'title' => "Kingston's Gullies Get Plastic Interceptors",
                    'project' => 'Kingston Harbour Gully Interceptors',
                    'summary' => 'Interceptors in the gullies of Kingston stop plastic before it reaches the harbour.',
                    'text' => "When it rains in Kingston, the city's gullies carry plastic straight into Kingston Harbour, one of the largest natural harbours in the world. CleanSea is installing interceptors in these gullies to catch the waste before it reaches the sea.\n\n"
                        ."The interceptors are strong metal nets that let water through but hold back bottles, bags and foam containers. After every storm, local crews empty them and bring the waste to a sorting site.\n\n"
                        .'Communities along the gullies are part of the project too, with clean-up days and information about proper waste disposal. The first interceptors are in place, and more will follow as funding grows.',
                    'image_path' => 'images/updates/kingston-harbour.jpg',
                    'days_ago' => 21,
                ],
                [
                    'title' => 'Roatán Dive Shops Launch a Debris Reporting System',
                    'project' => 'Roatán Reef Debris Removal',
                    'summary' => 'Divers and boat operators around Roatán can now report debris on the reef right away.',
                    'text' => "Dive shops and boat operators on Roatán can now report debris on the reef as soon as they see it. Each report includes the location and a photo, and the cleanup team plans its dives around the reports.\n\n"
                        ."This means lost nets and plastic are removed within days instead of months, before they can damage the coral. In the first weeks, more than forty reports came in from divers, snorkel guides and fishermen.\n\n"
                        .'The reporting system will stay in use after the project is finished, so the local dive community can keep looking after its reef.',
                    'image_path' => 'images/updates/roatan-reef.webp',
                    'days_ago' => 8,
                ],
                [
                    'title' => 'A Barrier for the Motagua River',
                    'project' => 'Motagua River Waste Barrier',
                    'summary' => 'A large waste barrier will stop plastic from the Motagua River reaching the Caribbean coast of Honduras.',
                    'text' => "The Motagua River carries enormous amounts of plastic to the Caribbean coast of Honduras, where it washes up on beaches around Omoa. CleanSea is preparing a large waste barrier near the river mouth to stop it.\n\n"
                        ."The barrier has to withstand strong currents and floods during the rainy season, so engineers have designed it to bend with the water instead of breaking. Local workers will empty the barrier and sort the waste on shore.\n\n"
                        .'Fishermen and beach communities around Omoa strongly support the project, because the plastic affects both their catches and their tourism. Fundraising is underway.',
                    'image_path' => 'images/updates/motagua-river.jpg',
                    'days_ago' => 30,
                ],
                [
                    'title' => "Fishing for Plastic in Amsterdam's Canals",
                    'project' => 'Amsterdam Canal Plastic Fishing',
                    'summary' => 'Residents and visitors can join boat trips to fish plastic out of the Amsterdam canals.',
                    'text' => "Amsterdam's canals are famous all over the world, but plastic bottles, cups and bags end up in them every day. Through this project, residents and visitors can join a boat trip and fish plastic out of the water with nets.\n\n"
                        ."Every trip removes several kilos of waste, and everything collected is recorded. Participants learn how plastic from the city travels through the canals and rivers to the North Sea.\n\n"
                        .'The trips are popular with schools and companies, and the project is growing quickly.',
                    'image_path' => 'images/updates/amsterdam-canal-boat.jpg',
                    'days_ago' => 50,
                ],
                [
                    'title' => 'Amsterdam Canal Plastic Becomes Office Furniture',
                    'project' => 'Amsterdam Canal Plastic Fishing',
                    'summary' => 'Plastic fished from the canals is being recycled into tables and chairs.',
                    'text' => "The plastic fished from Amsterdam's canals now gets a second life. Together with a local design studio, the project turns the collected bottles and containers into tables, chairs and acoustic panels for offices.\n\n"
                        ."The plastic is cleaned, shredded and pressed into new shapes. Each piece of furniture shows where its plastic came from, which makes it a conversation starter about waste in the city.\n\n"
                        .'The first furniture has been delivered, and the profits are used to fund more plastic fishing trips.',
                    'image_path' => 'images/updates/amsterdam-canal.jpg',
                    'days_ago' => 3,
                ],
                [
                    'title' => 'Wadden Islands Beaches Cleared',
                    'project' => 'Wadden Sea Beach Cleanup',
                    'summary' => 'The cleanup of the Wadden Sea beaches has been completed.',
                    'text' => "The Wadden Sea is a UNESCO World Heritage Site and an important stop for millions of migratory birds. Its island beaches catch a lot of plastic and lost fishing gear from the North Sea, and CleanSea organised a large cleanup with island residents and volunteers.\n\n"
                        ."Over several months, volunteers walked the beaches of the islands and removed everything from bottle caps to large pieces of fishing net. Birdwatchers helped to plan the cleanups around the breeding season, so the birds were not disturbed.\n\n"
                        .'The project has reached its goal, and island councils have agreed to continue the yearly cleanups themselves.',
                    'image_path' => 'images/updates/wadden-sea-beach.jpg',
                    'days_ago' => 88,
                ],
                [
                    'title' => 'Litter Booms Stretch Across Durban Harbour',
                    'project' => 'Durban Harbour Litter Booms',
                    'summary' => 'Floating litter booms now catch plastic in the rivers that flow into Durban Harbour.',
                    'text' => "Durban has one of the busiest harbours in Africa, and the rivers and canals around it carry plastic from the city into the Indian Ocean. CleanSea has installed floating litter booms across the waterways that carry the most waste.\n\n"
                        ."The booms float on the surface and guide waste to the bank, where crews can lift it out. They are built to let fish and small boats pass underneath.\n\n"
                        .'Local job programmes provide the crews who empty and maintain the booms, so the project also creates work for people from the area.',
                    'image_path' => 'images/updates/durban-harbour.jpg',
                    'days_ago' => 48,
                ],
                [
                    'title' => 'Durban Booms Catch Their First Flood Waste',
                    'project' => 'Durban Harbour Litter Booms',
                    'summary' => 'After heavy rain, the litter booms in Durban stopped tonnes of waste in a single week.',
                    'text' => "Heavy rain in Durban put the new litter booms to the test. In a single week, the booms stopped several tonnes of plastic and other waste that would otherwise have washed into the harbour and onto the city's beaches.\n\n"
                        ."Crews worked long days to empty the booms, and the team learned which locations need stronger anchors for the next storm. Beaches that were often covered in plastic after floods stayed much cleaner this time.\n\n"
                        .'The results show how important the booms are, and the team is now raising funds for more booms on the remaining rivers.',
                    'image_path' => 'images/updates/durban-beach.jpg',
                    'days_ago' => 10,
                ],
                [
                    'title' => 'Jukskei River Cleanup Wraps Up',
                    'project' => 'Jukskei River Cleanup',
                    'summary' => 'The Jukskei River in Johannesburg is cleaner after a successful cleanup project.',
                    'text' => "The Jukskei River flows through Johannesburg and eventually reaches the Indian Ocean via the Limpopo River. For years it was choked with plastic, especially after storms, and CleanSea supported local groups in cleaning it up.\n\n"
                        ."Volunteers cleared long stretches of the riverbank, and litter traps were placed at the points where waste collects. Residents were trained to empty the traps and to report illegal dumping.\n\n"
                        .'The project has reached its goal. The local river groups will continue the work, and the litter traps stay in place.',
                    'image_path' => 'images/updates/jukskei-river.jpg',
                    'days_ago' => 70,
                ],
                [
                    'title' => 'Suva Harbour Cleanup Gets Underway',
                    'project' => 'Suva Harbour Cleanup',
                    'summary' => 'CleanSea and local partners have started removing waste from Suva Harbour in Fiji.',
                    'text' => "Suva is the capital of Fiji and its harbour is the busiest port in the South Pacific islands. Waste from the city and from ships collects in the harbour and along the nearby mangroves.\n\n"
                        ."After the success of the Fiji Shoreline Protection project, CleanSea is now working with local partners to clean up the harbour. Boat crews remove floating waste, and volunteers clear the mangrove edges where plastic gets trapped.\n\n"
                        .'Market vendors and schools are also involved, with campaigns to reduce single-use plastic in the city.',
                    'image_path' => 'images/updates/suva-harbour.avif',
                    'days_ago' => 14,
                ],
                [
                    'title' => 'CleanSea Is Now Active in Ten Countries',
                    'project' => 'CleanSea Global',
                    'summary' => 'From Bangkok to Amsterdam, CleanSea projects now cover ten countries on six continents.',
                    'text' => "CleanSea started with a single river barrier. Today, our projects stretch across ten countries, from the rivers of Thailand and India to the reefs of Honduras and the harbours of South Africa and Fiji.\n\n"
                        ."A donation to CleanSea Global supports all of these projects at once. The money goes where it is needed most, whether that is a new barrier, equipment for divers or training for local crews.\n\n"
                        .'Thank you to everyone who has supported us so far. Follow the updates on this page to see what your support makes possible.',
                    'image_path' => 'images/updates/global-ocean.jpg',
                    'days_ago' => 1,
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
                    // Articles without a date are the oldest ones, so the newer article of a project is its latest.
                    now()->subDays($article['days_ago'] ?? 120),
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
                    'project' => 'Citarum River Cleanup',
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
     * @param  CarbonInterface|null  $createdAt  When a new record was made, now by default.
     */
    private function upsertRecord(string $table, array $identity, array $values, ?CarbonInterface $createdAt = null): int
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
            'created_at' => $createdAt ?? now(),
            'updated_at' => $createdAt ?? now(),
        ]);
    }
}
