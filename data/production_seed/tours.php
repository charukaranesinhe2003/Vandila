<?php
/** Original marketing inventory built only from verified Sri Lankan places. */

$destinationRows = require __DIR__ . '/destinations.php';
$destinations = [];
foreach ($destinationRows as $row) {
    $destinations[$row['slug']] = $row;
}

$activityLibrary = [
    'colombo'=>['Guided walk through the Fort and Pettah districts','Taste a selection of Sri Lankan street food with dietary checks','Sunset pause beside the Indian Ocean'],
    'negombo'=>['Orientation drive along the lagoon and historic canal','Visit the working fish-market area when operating','Rest after the international flight'],
    'galle'=>['Walk the UNESCO-listed fort ramparts with a heritage guide','Explore the fort street grid and places of worship','Allow independent time for galleries and cafés'],
    'unawatuna'=>['Relax beside the bay subject to sea conditions','Optional short coastal walk toward Rumassala','Free evening near the beach'],
    'mirissa'=>['Beach time subject to flags and sea conditions','Optional responsible seasonal whale-watching excursion','Visit a coastal viewpoint without approaching cliff edges'],
    'weligama'=>['Beginner surf lesson matched to swell and ability','Observe the working bay and fishing activity respectfully','Free time for local cafés'],
    'bentota'=>['Slow boat excursion on the river with a responsible operator','Beach time subject to sea conditions','Optional garden or wellness visit'],
    'hikkaduwa'=>['Coastal walk and reef-conservation briefing','Optional snorkeling only when conditions and rules permit','Free time along the beach town'],
    'wadduwa'=>['Settle into a west-coast resort','Walk the coconut-lined shore near sunset','Optional spa treatment booked separately'],
    'kalutara'=>['Visit the coastal town and river landscape','Pause at a local temple with respectful dress','Relax at the hotel'],
    'yala-national-park'=>['Permitted safari in a private jeep','Observe dry-zone habitats and birds without crowding wildlife','Picnic or hotel meal outside sensitive habitat'],
    'tissamaharama'=>['Walk beside Tissa Wewa at a quiet hour','Visit the historic dagoba precinct respectfully','Prepare for an early safari departure'],
    'udawalawe-national-park'=>['Permitted safari across grassland and reservoir habitats','Responsible elephant and bird observation','Return before the hottest part of the day when scheduled'],
    'ella'=>['Walk to a highland viewpoint at a comfortable pace','See the Nine Arch Bridge from a safe public viewpoint','Explore tea-country lanes and cafés'],
    'haputale'=>['Ride a local train segment when operating','Walk an estate road with permission','Watch cloud lift across the southern escarpment'],
    'nuwara-eliya'=>['Visit a working tea estate with a production explanation','Walk through the highland town and market','Pause beside Gregory Lake without motorized activity'],
    'kandy'=>['Visit the Temple of the Sacred Tooth Relic with modest dress','Walk beside Kandy Lake','Meet a verified craft or cultural practitioner'],
    'sigiriya'=>['Explore Sigiriya’s water and boulder gardens','Optional rock ascent for travelers comfortable with steep exposed stairs','Discuss ancient hydraulic engineering and conservation'],
    'dambulla'=>['Climb to the Rangiri Dambulla cave temple','View Buddhist murals and sculpture without flash','Visit the produce-market area if time permits'],
    'habarana'=>['Guided rural landscape walk','Low-impact canoe or village-tank activity when safe','Optional seasonal national-park safari chosen by current conditions'],
    'polonnaruwa'=>['Guided circuit of the ancient royal city','Visit Gal Vihara and reservoir landscapes','Optional bicycle segment on permitted routes'],
    'anuradhapura'=>['Explore the sacred city with a heritage guide','Visit major stupas and monastic remains','Observe active worship respectfully near Sri Maha Bodhi'],
    'trincomalee'=>['Visit Koneswaram temple and harbor viewpoints','Explore layered maritime history','Free evening on the east coast'],
    'nilaveli'=>['Unhurried beach time','Optional permitted marine excursion when wind and visibility allow','Sunrise walk along the shore'],
    'pasikudah'=>['Rest beside the broad east-coast bay','Optional non-motorized water activity in suitable conditions','Free resort time'],
    'arugam-bay'=>['Surf session matched to ability and swell','Explore lagoon-edge landscapes without disturbing wildlife','Free time in the coastal village'],
    'jaffna'=>['Visit Nallur Kandaswamy Kovil with appropriate etiquette','Explore Jaffna market and regional cuisine','Walk the fort and waterfront with historical context'],
    'kalpitiya'=>['Explore the lagoon peninsula','Optional kitesurf lesson with a qualified operator','Optional responsible seasonal dolphin excursion'],
    'wilpattu-national-park'=>['Full or half-day permitted safari','Patient observation around forest and villu habitats','Picnic only in designated areas'],
    'sinharaja'=>['Enter with an authorized forest guide','Look for endemic birds and rainforest ecology','Use leech protection and remain on established paths'],
    'kitulgala'=>['Safety briefing beside the Kelani River','Optional white-water rafting matched to water level and ability','Guided rainforest walk as a lower-intensity alternative'],
    'ratnapura'=>['Learn about Sri Lanka’s gem geology and licensed trade','Visit the market town without unsafe mine entry','Continue through wet-zone valleys'],
    'horton-plains'=>['Early guided walk on the main park circuit','Observe montane grassland and cloud forest','Return all food and waste through the park gate'],
    'matale'=>['Visit a transparent spice-growing demonstration','Discuss cultivation and Sri Lankan cooking','Continue through the central hills'],
    'neboda'=>['Slow estate walk on established paths','Property-based wellness time','Quiet evening in the wet-zone countryside'],
];

function buildItinerary(array $stops, array $destinations, array $activityLibrary): array
{
    $days = [];
    $count = count($stops);
    foreach ($stops as $index => $stop) {
        $day = $index + 1;
        $destination = $destinations[$stop['to']];
        $fromName = $stop['from'] === 'airport' ? 'Bandaranaike International Airport' : ($destinations[$stop['from']]['name'] ?? $stop['from']);
        $toName = $destination['name'];
        $isArrival = $index === 0 && $stop['from'] === 'airport';
        $isDeparture = !empty($stop['departure']);
        $activities = $stop['activities'] ?? array_slice($activityLibrary[$stop['to']] ?? [], 0, 3);
        $transfer = (float)($stop['hours'] ?? 0) > 0
            ? sprintf('The road transfer is approximately %d km and %s hours before comfort and traffic stops.', (int)$stop['km'], $stop['hours'])
            : 'Activities are arranged locally with no substantial intercity road transfer.';
        $opening = $isArrival
            ? 'Meet the Vandila representative after immigration and baggage collection. The first day is deliberately light so flight delays and jet lag do not compress sightseeing.'
            : ($isDeparture
                ? 'Check out with enough margin for traffic, airport security and the airline’s reporting requirement.'
                : "After breakfast, check out and continue from {$fromName} toward {$toName} at a measured pace.");
        $days[] = [
            'day'=>$day,
            'title'=>$isDeparture ? "Departure from {$fromName}" : ($isArrival ? "Arrival and transfer to {$toName}" : "{$fromName} to {$toName}"),
            'starting_location'=>$fromName,
            'ending_location'=>$isDeparture ? 'Bandaranaike International Airport' : $toName,
            'main_destination'=>$toName,
            'destination_slug'=>$stop['to'],
            'description'=>$opening . ' ' . $transfer . ' ' . implode('. ', $activities) . '.',
            'attractions'=>$activities,
            'activities'=>$activities,
            'hotel'=>null,
            'room_category'=>null,
            'meal_plan'=>$isArrival ? 'No meal guaranteed on arrival day' : 'Breakfast; other meals as shown in final quote',
            'included_meals'=>$isArrival ? [] : ['Breakfast'],
            'transportation_type'=>$stop['transport'] ?? 'Private air-conditioned vehicle with licensed chauffeur',
            'approximate_driving_distance_km'=>(int)($stop['km'] ?? 0),
            'approximate_travel_time'=>$stop['hours'] ?? 'Local travel only',
            'check_in_out'=>$isDeparture ? 'Hotel check-out before the airport transfer' : ($isArrival ? 'Check-in normally from 14:00; early access is subject to availability' : 'Check out after breakfast; next hotel check-in normally from 14:00'),
            'free_time'=>!empty($stop['free']) ? 'Free time is protected in the schedule.' : 'Short personal time is included where operating hours allow.',
            'optional_activities'=>$stop['optional'] ?? [],
            'important_notes'=>$stop['notes'] ?? ($isDeparture ? 'Departure pickup will be set from the confirmed flight time, not from a fixed generic schedule.' : 'Operating order may change for weather, site notices and guest wellbeing without changing the route’s intent.'),
            'images'=>[],
            'latitude'=>$destination['lat'],
            'longitude'=>$destination['lon'],
            'overnight'=>!$isDeparture,
        ];
    }
    return $days;
}

function tour(array $definition, array $destinations, array $activityLibrary): array
{
    $days = buildItinerary($definition['stops'], $destinations, $activityLibrary);
    $routeNames = [];
    foreach ($definition['stops'] as $stop) {
        if (empty($stop['departure'])) $routeNames[] = $destinations[$stop['to']]['name'];
    }
    $routeNames = array_values(array_unique($routeNames));
    $dayCount = count($days);
    $definition['duration'] = $dayCount . ' Days / ' . ($dayCount - 1) . ' Nights';
    $definition['nights'] = (string)($dayCount - 1);
    $definition['location'] = implode(', ', array_slice($routeNames, 0, 5));
    $definition['itinerary'] = $days;
    $definition['route_slugs'] = array_values(array_unique(array_column($definition['stops'], 'to')));
    unset($definition['stops']);
    return $definition;
}

$common = [
    'price'=>0,'child_price'=>0,'child_same'=>0,'currency'=>'LKR','pricing_status'=>'quote_required','publication_status'=>'published','group_size'=>'2–12 guests','transport'=>'Private air-conditioned vehicle with licensed chauffeur; rail sectors only when confirmed','start_end'=>'Bandaranaike International Airport (CMB)','pickup'=>'Bandaranaike International Airport or agreed Colombo-area hotel','tour_type'=>'Private, flexible-date, tailor-made departure','fixed_dates'=>[],
    'inclusions'=>['Meet-and-assist and private road transport described in the itinerary','Accommodation and meal plan only after hotel and validity are confirmed in the written quote','English-speaking chauffeur-guide or separate guide as confirmed','24-hour local operations contact during travel'],
    'exclusions'=>['International or domestic flights','Entrance tickets, safari jeeps, rail tickets and activities until itemized in the quote','Meals and beverages not explicitly confirmed','Visa, insurance, tips and personal expenses'],
    'important'=>['This itinerary is a production route, but the selling price is request-based because transport, guide and entrance costs are not contractually verified.','Hotel contract rates are market- and date-restricted and cannot be published as public retail prices.','Wildlife, marine life, train operation and weather conditions are never guaranteed.','Final timing is reconfirmed against current opening hours, park notices, rail operation and flight details.'],
    'legal'=>['payment_policy'=>'A written quotation states deposit stages, balance date and accepted payment method. No generic unverified payment terms are imposed.','cancellation_policy'=>'Cancellation terms are issued with the final quotation and include each confirmed supplier’s applicable conditions.','health_safety'=>'Travelers must disclose mobility, dietary and medical requirements before confirmation. Safaris, hikes, rafting, surfing and boats remain subject to conditions and operator safety checks.','accessibility'=>'The route can be adapted, but many heritage sites, beaches, safari vehicles and highland trails are not barrier-free.','sustainability'=>'Small private groups, refillable water, licensed guides, respectful wildlife distance and locally owned services are prioritized where available.','packing'=>'Light breathable clothing, temple-appropriate shoulder and knee coverage, rain layer, sun protection, insect repellent, reusable bottle, secure walking shoes and a warm highland layer.'],
];

$definitions = [
    ['slug'=>'cultural-triangle-essentials','title'=>'Cultural Triangle Essentials','subtitle'=>'Ancient engineering, sacred caves and Kandy traditions','category'=>'Culture','overview'=>'A compact Sri Lanka heritage tour linking Dambulla, Sigiriya, Polonnaruwa and Kandy without backtracking. Early starts balance tropical heat with enough time to understand living Buddhist traditions as well as archaeology.','badge'=>'Heritage','popular'=>1,'best'=>'January to March; possible year-round with heat and rain planning','group_size'=>'2–10 guests','highlights'=>['Sigiriya water gardens and optional rock ascent','Rangiri Dambulla cave temple','Polonnaruwa royal-city circuit','Temple of the Sacred Tooth Relic'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'dambulla','km'=>135,'hours'=>'3.5'],['from'=>'dambulla','to'=>'sigiriya','km'=>25,'hours'=>'0.75'],['from'=>'sigiriya','to'=>'polonnaruwa','km'=>58,'hours'=>'1.5'],['from'=>'polonnaruwa','to'=>'kandy','km'=>145,'hours'=>'4'],['from'=>'kandy','to'=>'colombo','km'=>120,'hours'=>'3.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'grand-heritage-island-route','title'=>'Grand Heritage Island Route','subtitle'=>'Sri Lanka’s ancient capitals, highlands and fortified coast','category'=>'Cultural','overview'=>'A broad heritage journey from Anuradhapura and the Cultural Triangle through Kandy and tea country to Galle. The route moves steadily south and leaves recovery time after the longest transfers.','badge'=>'Grand Tour','popular'=>1,'best'=>'January to March for the most balanced cross-island conditions','group_size'=>'2–12 guests','highlights'=>['Anuradhapura sacred landscape','Sigiriya and Polonnaruwa','Kandy and tea country','UNESCO-listed Galle Fort'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'anuradhapura','km'=>170,'hours'=>'4'],['from'=>'anuradhapura','to'=>'sigiriya','km'=>75,'hours'=>'2'],['from'=>'sigiriya','to'=>'polonnaruwa','km'=>58,'hours'=>'1.5'],['from'=>'polonnaruwa','to'=>'dambulla','km'=>70,'hours'=>'2'],['from'=>'dambulla','to'=>'kandy','km'=>75,'hours'=>'2.5'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'galle','km'=>250,'hours'=>'6','notes'=>'This is the route’s longest transfer and includes comfort and meal stops.'],['from'=>'galle','to'=>'colombo','km'=>125,'hours'=>'2.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'hill-country-rail-and-tea','title'=>'Hill Country Rail & Tea Journey','subtitle'=>'Kandy, Nuwara Eliya, Haputale and Ella at an unhurried pace','category'=>'Adventure','overview'=>'A highland-focused tour combining sacred Kandy, tea estates, cool-climate towns and a scenic rail sector. Rail seats and operation are reconfirmed; a road vehicle remains available for luggage and disruptions.','badge'=>'Scenic Rail','popular'=>1,'best'=>'January to March for clearer spells; rail runs year-round subject to operation','group_size'=>'2–8 guests','highlights'=>['Kandy sacred city','Tea-estate interpretation','Confirmed scenic rail sector where operating','Ella viewpoints and highland walks'],
     'stops'=>[['from'=>'airport','to'=>'kandy','km'=>105,'hours'=>'3.5'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'haputale','km'=>50,'hours'=>'2','transport'=>'Reserved train where confirmed; support vehicle for luggage'],['from'=>'haputale','to'=>'ella','km'=>25,'hours'=>'1','transport'=>'Train or private vehicle according to confirmed operation'],['from'=>'ella','to'=>'ella','km'=>20,'hours'=>'Local travel only','free'=>true],['from'=>'ella','to'=>'colombo','km'=>205,'hours'=>'5.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'tea-country-and-southern-fort','title'=>'Tea Country & Southern Fort','subtitle'=>'Central highlands to the Indian Ocean','category'=>'Culture','overview'=>'This southbound route pairs Kandy and tea country with Ella’s ridges and Galle’s living fort. Two nights in the hills prevent the rail experience from becoming a rushed photo stop.','badge'=>'Culture & Coast','best'=>'January to April','group_size'=>'2–10 guests','highlights'=>['Temple traditions in Kandy','Nuwara Eliya tea country','Ella walking options','Galle Fort ramparts'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'kandy','km'=>115,'hours'=>'3.5'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'ella','km'=>55,'hours'=>'2.5','transport'=>'Reserved train where confirmed; road fallback retained'],['from'=>'ella','to'=>'ella','km'=>20,'hours'=>'Local travel only'],['from'=>'ella','to'=>'galle','km'=>200,'hours'=>'5'],['from'=>'galle','to'=>'colombo','km'=>125,'hours'=>'2.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'southern-wildlife-and-coast','title'=>'Southern Wildlife & Coast','subtitle'=>'Udawalawe, Yala landscapes and the southern bays','category'=>'Wildlife','overview'=>'A responsible wildlife route through Udawalawe and Yala before easing onto the south coast. Safaris are timed for conditions and animal welfare, with no promise of specific sightings.','badge'=>'Wildlife','popular'=>1,'best'=>'February to July, adjusted for park notices and south-coast sea conditions','group_size'=>'2–8 guests','highlights'=>['Udawalawe grassland safari','Tissamaharama reservoir birdlife','Yala dry-zone habitats','Mirissa and Galle coast'],
     'stops'=>[['from'=>'airport','to'=>'colombo','km'=>35,'hours'=>'1.25'],['from'=>'colombo','to'=>'udawalawe-national-park','km'=>165,'hours'=>'4'],['from'=>'udawalawe-national-park','to'=>'tissamaharama','km'=>70,'hours'=>'1.75'],['from'=>'tissamaharama','to'=>'yala-national-park','km'=>35,'hours'=>'1','notes'=>'Safari timing and block selection follow current park advice.'],['from'=>'yala-national-park','to'=>'mirissa','km'=>155,'hours'=>'3.5'],['from'=>'mirissa','to'=>'galle','km'=>35,'hours'=>'1'],['from'=>'galle','to'=>'colombo','km'=>125,'hours'=>'2.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'rainforest-and-birding-trail','title'=>'Rainforest & Birding Trail','subtitle'=>'Kelani Valley, Sinharaja and southern wetlands','category'=>'Wildlife','overview'=>'A nature-led route for travelers who value patient observation over species checklists. Authorized forest guiding, quiet starts and flexible weather windows are built into the program.','badge'=>'Nature','best'=>'January to April or August to September for relatively drier rainforest windows','group_size'=>'2–6 guests','highlights'=>['Kitulgala rainforest edge','Authorized Sinharaja walk','Udawalawe habitat mosaic','Reservoir birding near Tissamaharama'],
     'stops'=>[['from'=>'airport','to'=>'colombo','km'=>35,'hours'=>'1.25'],['from'=>'colombo','to'=>'kitulgala','km'=>95,'hours'=>'3'],['from'=>'kitulgala','to'=>'sinharaja','km'=>145,'hours'=>'4.5'],['from'=>'sinharaja','to'=>'sinharaja','km'=>15,'hours'=>'Local travel only'],['from'=>'sinharaja','to'=>'udawalawe-national-park','km'=>95,'hours'=>'3'],['from'=>'udawalawe-national-park','to'=>'tissamaharama','km'=>70,'hours'=>'1.75'],['from'=>'tissamaharama','to'=>'colombo','km'=>265,'hours'=>'5.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'south-coast-beach-journey','title'=>'South Coast Beach Journey','subtitle'=>'Wadduwa to Mirissa with river, reef and fort landscapes','category'=>'Beach','overview'=>'A west-to-south coast holiday with short transfers, protected free time and a cultural pause in Galle. Marine and water activities remain optional and condition-led.','badge'=>'Beach','popular'=>1,'best'=>'December to April','group_size'=>'2–10 guests','highlights'=>['Wadduwa resort start','Bentota River landscape','Hikkaduwa and Galle coast','Weligama and Mirissa bays'],
     'stops'=>[['from'=>'airport','to'=>'wadduwa','km'=>75,'hours'=>'2'],['from'=>'wadduwa','to'=>'bentota','km'=>35,'hours'=>'1'],['from'=>'bentota','to'=>'hikkaduwa','km'=>40,'hours'=>'1'],['from'=>'hikkaduwa','to'=>'galle','km'=>20,'hours'=>'0.5'],['from'=>'galle','to'=>'unawatuna','km'=>7,'hours'=>'0.25','free'=>true],['from'=>'unawatuna','to'=>'weligama','km'=>30,'hours'=>'0.75'],['from'=>'weligama','to'=>'mirissa','km'=>8,'hours'=>'0.25','free'=>true],['from'=>'mirissa','to'=>'colombo','km'=>150,'hours'=>'3'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'east-coast-cultural-beaches','title'=>'East Coast Cultural Beaches','subtitle'=>'Sigiriya, Trincomalee, Nilaveli and Pasikudah','category'=>'Beach','overview'=>'Designed for the east-coast season, this route crosses the Cultural Triangle before settling into Trincomalee, Nilaveli and Pasikudah. Beach days are intentionally spacious.','badge'=>'East Coast','best'=>'May to September','group_size'=>'2–10 guests','highlights'=>['Sigiriya landscape','Trincomalee harbor and Koneswaram','Nilaveli beach','Pasikudah bay'],
     'stops'=>[['from'=>'airport','to'=>'sigiriya','km'=>150,'hours'=>'4'],['from'=>'sigiriya','to'=>'sigiriya','km'=>25,'hours'=>'Local travel only'],['from'=>'sigiriya','to'=>'trincomalee','km'=>100,'hours'=>'2.5'],['from'=>'trincomalee','to'=>'nilaveli','km'=>18,'hours'=>'0.5'],['from'=>'nilaveli','to'=>'nilaveli','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'nilaveli','to'=>'pasikudah','km'=>125,'hours'=>'3'],['from'=>'pasikudah','to'=>'pasikudah','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'pasikudah','to'=>'colombo','km'=>285,'hours'=>'6.5','notes'=>'This is a long cross-island transfer with planned comfort and meal stops.'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'two-coast-surf-adventure','title'=>'Two-Coast Surf Adventure','subtitle'=>'Weligama sessions, Arugam Bay breaks and Ella highlands','category'=>'Adventure','overview'=>'A seasonal surf itinerary that combines beginner-friendly Weligama options with Arugam Bay and a restorative highland stop. Coaching always follows swell, weather and ability.','badge'=>'Surf','best'=>'May to September for Arugam Bay; shoulder dates require route adjustment','group_size'=>'2–8 guests','highlights'=>['Weligama coaching','Southern coastal culture','Arugam Bay surf season','Ella recovery day'],
     'stops'=>[['from'=>'airport','to'=>'colombo','km'=>35,'hours'=>'1.25'],['from'=>'colombo','to'=>'weligama','km'=>165,'hours'=>'3'],['from'=>'weligama','to'=>'weligama','km'=>10,'hours'=>'Local travel only'],['from'=>'weligama','to'=>'mirissa','km'=>8,'hours'=>'0.25','free'=>true],['from'=>'mirissa','to'=>'arugam-bay','km'=>250,'hours'=>'6'],['from'=>'arugam-bay','to'=>'arugam-bay','km'=>15,'hours'=>'Local travel only'],['from'=>'arugam-bay','to'=>'ella','km'=>135,'hours'=>'3.5'],['from'=>'ella','to'=>'colombo','km'=>205,'hours'=>'5.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'northern-peninsula-discovery','title'=>'Northern Peninsula Discovery','subtitle'=>'Ancient Anuradhapura, Wilpattu and Jaffna culture','category'=>'Culture','overview'=>'A measured northern route with time for Anuradhapura’s sacred landscape, a patient Wilpattu safari and Jaffna’s distinct food and religious traditions.','badge'=>'Northern Sri Lanka','best'=>'January to September, avoiding the hottest midday periods','group_size'=>'2–8 guests','highlights'=>['Anuradhapura sacred city','Wilpattu villu landscapes','Jaffna markets and kovils','Trincomalee harbor'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'anuradhapura','km'=>170,'hours'=>'4'],['from'=>'anuradhapura','to'=>'wilpattu-national-park','km'=>45,'hours'=>'1.25'],['from'=>'wilpattu-national-park','to'=>'jaffna','km'=>190,'hours'=>'4.5'],['from'=>'jaffna','to'=>'jaffna','km'=>30,'hours'=>'Local travel only'],['from'=>'jaffna','to'=>'trincomalee','km'=>235,'hours'=>'5.5'],['from'=>'trincomalee','to'=>'sigiriya','km'=>100,'hours'=>'2.5'],['from'=>'sigiriya','to'=>'colombo','km'=>175,'hours'=>'4.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'family-island-discovery','title'=>'Family Island Discovery','subtitle'=>'Gentle heritage, nature and beach time','category'=>'Family','overview'=>'A family-paced circuit with shorter cultural visits, flexible climb choices and protected pool or beach time. Child policies and room capacity are checked against the selected contract before confirmation.','badge'=>'Family','popular'=>1,'best'=>'January to March; east-coast variant available May to September','group_size'=>'2–10 guests','highlights'=>['Flexible Dambulla and Sigiriya visits','Habarana rural landscape','Kandy cultural orientation','Bentota beach and river time'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'dambulla','km'=>135,'hours'=>'3.5'],['from'=>'dambulla','to'=>'sigiriya','km'=>25,'hours'=>'0.75'],['from'=>'sigiriya','to'=>'habarana','km'=>18,'hours'=>'0.5','free'=>true],['from'=>'habarana','to'=>'kandy','km'=>105,'hours'=>'3'],['from'=>'kandy','to'=>'bentota','km'=>180,'hours'=>'4.5'],['from'=>'bentota','to'=>'bentota','km'=>15,'hours'=>'Local travel only','free'=>true],['from'=>'bentota','to'=>'colombo','km'=>85,'hours'=>'2'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'highland-coast-honeymoon','title'=>'Highland & Coast Honeymoon','subtitle'=>'Private hill-country moments and a quiet southern finish','category'=>'Honeymoon','overview'=>'A private honeymoon route with gentle Kandy and tea-country experiences, a scenic rail opportunity and a relaxed Galle–Bentota coast finish. Hotel honeymoon amenities apply only where the contract prerequisites are met.','badge'=>'Honeymoon','best'=>'January to April','group_size'=>'2 guests','highlights'=>['Private Kandy orientation','Tea-country estate visit','Ella viewpoints','Galle and Bentota coast'],
     'stops'=>[['from'=>'airport','to'=>'wadduwa','km'=>75,'hours'=>'2'],['from'=>'wadduwa','to'=>'kandy','km'=>135,'hours'=>'4'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'ella','km'=>55,'hours'=>'2.5','transport'=>'Reserved train where confirmed; private road fallback'],['from'=>'ella','to'=>'galle','km'=>200,'hours'=>'5'],['from'=>'galle','to'=>'galle','km'=>15,'hours'=>'Local travel only','free'=>true],['from'=>'galle','to'=>'bentota','km'=>70,'hours'=>'1.5'],['from'=>'bentota','to'=>'colombo','km'=>85,'hours'=>'2'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'signature-villas-and-estates','title'=>'Signature Villas & Estates','subtitle'=>'Wadduwa architecture, Neboda wellness and Sigiriya villas','category'=>'Luxury','overview'=>'A premium private route built around hotels verified in the supplied contracts. Contract rates remain confidential components of a written quote and are matched to market, room, meal plan and stay date.','badge'=>'Luxury','best'=>'January to April or July to September with coast-specific planning','group_size'=>'2–6 guests','highlights'=>['Geoffrey Bawa architecture in Wadduwa','Neboda estate retreat','Private-villa stay near Sigiriya','Kandy and Nuwara Eliya heritage hotels'],
     'stops'=>[['from'=>'airport','to'=>'wadduwa','km'=>75,'hours'=>'2'],['from'=>'wadduwa','to'=>'neboda','km'=>45,'hours'=>'1.5'],['from'=>'neboda','to'=>'sigiriya','km'=>205,'hours'=>'5.5'],['from'=>'sigiriya','to'=>'sigiriya','km'=>25,'hours'=>'Local travel only'],['from'=>'sigiriya','to'=>'kandy','km'=>95,'hours'=>'3'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'colombo','km'=>175,'hours'=>'5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'west-coast-wellness-retreat','title'=>'West Coast Wellness Retreat','subtitle'=>'Wadduwa, inland estate country and Bentota','category'=>'Luxury','overview'=>'A low-mileage restorative journey linking beach, forested estate country and the Bentota River. Treatments are optional and only confirmed after health screening and property availability.','badge'=>'Wellness','best'=>'December to March','group_size'=>'2–8 guests','highlights'=>['Wadduwa beach resort','Neboda estate calm','Bentota river landscape','Galle heritage day'],
     'stops'=>[['from'=>'airport','to'=>'wadduwa','km'=>75,'hours'=>'2'],['from'=>'wadduwa','to'=>'wadduwa','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'wadduwa','to'=>'neboda','km'=>45,'hours'=>'1.5'],['from'=>'neboda','to'=>'neboda','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'neboda','to'=>'bentota','km'=>45,'hours'=>'1.5'],['from'=>'bentota','to'=>'galle','km'=>70,'hours'=>'1.5'],['from'=>'galle','to'=>'colombo','km'=>125,'hours'=>'2.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'colombo-stopover-three-days','title'=>'Colombo Stopover in Three Days','subtitle'=>'Airport ease, capital flavors and a west-coast pause','category'=>'Culture','overview'=>'A realistic short stopover that avoids an exhausting first-day program. It combines Negombo’s lagoon edge, a guided Colombo day and a final coastal night positioned for the airport.','badge'=>'Short Break','best'=>'Year-round; December to March generally suits the west coast','group_size'=>'1–8 guests','highlights'=>['Easy Negombo arrival','Colombo food and architecture','Wadduwa coast','Private airport transfer'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'colombo','km'=>40,'hours'=>'1.5'],['from'=>'colombo','to'=>'wadduwa','km'=>40,'hours'=>'1.5'],['from'=>'wadduwa','to'=>'wadduwa','km'=>75,'hours'=>'2','departure'=>true]]],
    ['slug'=>'east-coast-family-escape','title'=>'East Coast Family Escape','subtitle'=>'Cultural Triangle learning and spacious beach days','category'=>'Family','overview'=>'A school-holiday-friendly east-coast route with two educational heritage days followed by long, flexible beach stays. Room capacity and child supplements are drawn only from the applicable hotel contract.','badge'=>'Family Beach','best'=>'May to September','group_size'=>'2–10 guests','highlights'=>['Dambulla cave temple','Flexible Sigiriya visit','Nilaveli beach time','Pasikudah family stay'],
     'stops'=>[['from'=>'airport','to'=>'dambulla','km'=>145,'hours'=>'4'],['from'=>'dambulla','to'=>'sigiriya','km'=>25,'hours'=>'0.75'],['from'=>'sigiriya','to'=>'trincomalee','km'=>100,'hours'=>'2.5'],['from'=>'trincomalee','to'=>'nilaveli','km'=>18,'hours'=>'0.5'],['from'=>'nilaveli','to'=>'nilaveli','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'nilaveli','to'=>'pasikudah','km'=>125,'hours'=>'3'],['from'=>'pasikudah','to'=>'pasikudah','km'=>10,'hours'=>'Local travel only','free'=>true],['from'=>'pasikudah','to'=>'colombo','km'=>285,'hours'=>'6.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'ancient-capitals-loop','title'=>'Ancient Capitals Loop','subtitle'=>'Anuradhapura, Polonnaruwa, Sigiriya and Dambulla','category'=>'Cultural','overview'=>'A focused archaeological route linking Sri Lanka’s ancient capitals in a logical clockwise circuit. Guided interpretation and midday rest help keep the large sacred and royal landscapes meaningful.','badge'=>'Archaeology','best'=>'January to March','group_size'=>'2–10 guests','highlights'=>['Anuradhapura pilgrimage landscape','Polonnaruwa royal city','Sigiriya gardens and citadel','Dambulla cave art'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'anuradhapura','km'=>170,'hours'=>'4'],['from'=>'anuradhapura','to'=>'polonnaruwa','km'=>105,'hours'=>'2.5'],['from'=>'polonnaruwa','to'=>'sigiriya','km'=>58,'hours'=>'1.5'],['from'=>'sigiriya','to'=>'dambulla','km'=>25,'hours'=>'0.75'],['from'=>'dambulla','to'=>'kandy','km'=>75,'hours'=>'2.5'],['from'=>'kandy','to'=>'colombo','km'=>120,'hours'=>'3.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'sri-lanka-photography-journey','title'=>'Sri Lanka Photography Journey','subtitle'=>'Dawn heritage, tea-country light and coastal blue hour','category'=>'Adventure','overview'=>'A small-group photography route built around light, patience and respectful access rather than staged encounters. Sunrise starts are balanced with midday rest and no wildlife sighting is promised.','badge'=>'Photography','best'=>'January to March; dates can shift for east-coast subjects','group_size'=>'2–6 guests','highlights'=>['Sigiriya landscape at changing light','Polonnaruwa stone and reservoir scenes','Tea-country rail and estates','Galle ramparts at blue hour'],
     'stops'=>[['from'=>'airport','to'=>'colombo','km'=>35,'hours'=>'1.25'],['from'=>'colombo','to'=>'sigiriya','km'=>175,'hours'=>'4.5'],['from'=>'sigiriya','to'=>'polonnaruwa','km'=>58,'hours'=>'1.5'],['from'=>'polonnaruwa','to'=>'kandy','km'=>145,'hours'=>'4'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'ella','km'=>55,'hours'=>'2.5','transport'=>'Reserved train where confirmed; road support retained'],['from'=>'ella','to'=>'galle','km'=>200,'hours'=>'5'],['from'=>'galle','to'=>'colombo','km'=>125,'hours'=>'2.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'highland-adventure-trail','title'=>'Highland Adventure Trail','subtitle'=>'Rafting choices, Horton Plains and Ella ridges','category'=>'Adventure','overview'=>'An active inland route that progresses from Kitulgala’s river valley to the Central Highlands and Ella. Every strenuous activity has a lower-intensity alternative and weather cancellation rule.','badge'=>'Active','best'=>'January to March; river activities require real-time water-level checks','group_size'=>'2–8 guests','highlights'=>['Optional Kitulgala rafting','Horton Plains early hike','Haputale ridge country','Ella trails'],
     'stops'=>[['from'=>'airport','to'=>'kitulgala','km'=>95,'hours'=>'3'],['from'=>'kitulgala','to'=>'nuwara-eliya','km'=>75,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'horton-plains','km'=>32,'hours'=>'1.25'],['from'=>'horton-plains','to'=>'haputale','km'=>45,'hours'=>'2'],['from'=>'haputale','to'=>'ella','km'=>25,'hours'=>'1'],['from'=>'ella','to'=>'udawalawe-national-park','km'=>95,'hours'=>'2.5'],['from'=>'udawalawe-national-park','to'=>'colombo','km'=>165,'hours'=>'4'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'island-highlights-fourteen-days','title'=>'Sri Lanka Island Highlights in Fourteen Days','subtitle'=>'Ancient cities, tea country, wildlife and the southern coast','category'=>'Culture','overview'=>'A comprehensive first journey through the island with a steady north-to-south flow and recovery days in the highlands and on the coast. It avoids repeated cross-country jumps while retaining Sri Lanka’s major landscape zones.','badge'=>'Best Seller','popular'=>1,'best'=>'January to March for the most balanced full-island route','group_size'=>'2–12 guests','highlights'=>['Ancient Anuradhapura and Sigiriya','Kandy and scenic highlands','Yala wildlife opportunity','Mirissa, Galle and Bentota coast'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'anuradhapura','km'=>170,'hours'=>'4'],['from'=>'anuradhapura','to'=>'sigiriya','km'=>75,'hours'=>'2'],['from'=>'sigiriya','to'=>'polonnaruwa','km'=>58,'hours'=>'1.5'],['from'=>'polonnaruwa','to'=>'kandy','km'=>145,'hours'=>'4'],['from'=>'kandy','to'=>'nuwara-eliya','km'=>80,'hours'=>'3'],['from'=>'nuwara-eliya','to'=>'ella','km'=>55,'hours'=>'2.5','transport'=>'Reserved train where confirmed; road support retained'],['from'=>'ella','to'=>'ella','km'=>20,'hours'=>'Local travel only','free'=>true],['from'=>'ella','to'=>'tissamaharama','km'=>90,'hours'=>'2.5'],['from'=>'tissamaharama','to'=>'yala-national-park','km'=>35,'hours'=>'1'],['from'=>'yala-national-park','to'=>'mirissa','km'=>155,'hours'=>'3.5'],['from'=>'mirissa','to'=>'galle','km'=>35,'hours'=>'1'],['from'=>'galle','to'=>'bentota','km'=>70,'hours'=>'1.5'],['from'=>'bentota','to'=>'colombo','km'=>85,'hours'=>'2'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
    ['slug'=>'kalpitiya-wilpattu-northwest','title'=>'Kalpitiya & Wilpattu Northwest','subtitle'=>'Lagoon winds, villu forests and ancient Anuradhapura','category'=>'Wildlife','overview'=>'A less-traveled northwest circuit combining Kalpitiya’s lagoon peninsula, a patient Wilpattu safari and Anuradhapura’s sacred city. Marine excursions and kitesurfing remain optional and seasonal.','badge'=>'Northwest','best'=>'February to September, adjusted for wind and park conditions','group_size'=>'2–8 guests','highlights'=>['Kalpitiya lagoon landscapes','Optional seasonal marine excursion','Wilpattu forest safari','Anuradhapura heritage'],
     'stops'=>[['from'=>'airport','to'=>'negombo','km'=>15,'hours'=>'0.5'],['from'=>'negombo','to'=>'kalpitiya','km'=>130,'hours'=>'3.5'],['from'=>'kalpitiya','to'=>'kalpitiya','km'=>20,'hours'=>'Local travel only'],['from'=>'kalpitiya','to'=>'wilpattu-national-park','km'=>85,'hours'=>'2.5'],['from'=>'wilpattu-national-park','to'=>'anuradhapura','km'=>45,'hours'=>'1.25'],['from'=>'anuradhapura','to'=>'colombo','km'=>205,'hours'=>'4.5'],['from'=>'colombo','to'=>'colombo','km'=>35,'hours'=>'1.25','departure'=>true]]],
];

$tours = [];
$imageMap = [
    'cultural-triangle-essentials' => 'sigiriya_rock.png',
    'grand-heritage-island-route' => 'kandy_temple.png',
    'hill-country-rail-and-tea' => 'ella_bridge.png',
    'tea-country-and-southern-fort' => 'ella_bridge.png',
    'southern-wildlife-and-coast' => 'yala_leopard.png',
    'south-coast-beach-journey' => 'mirissa_beach.png',
    'east-coast-cultural-beaches' => 'mirissa_beach.png',
    'sri-lanka-photography-journey' => 'sigiriya_rock.png',
    'island-highlights-fourteen-days' => 'sigiriya_rock.png'
];

foreach ($definitions as $definition) {
    $definition = array_merge($common, $definition);
    $definition['highlights'] = $definition['highlights'] ?? [];
    $definition['seo_title'] = $definition['title'] . ' | Sri Lanka Tour';
    $definition['seo_description'] = substr($definition['overview'], 0, 155);
    $definition['seo_keywords'] = implode(', ', ['Sri Lanka tour','Sri Lanka holiday',$definition['category'] . ' tour',strtolower($definition['title'])]);
    $definition['featured'] = !empty($definition['popular']);
    $tour = tour($definition, $destinations, $activityLibrary);
    
    if (isset($imageMap[$tour['slug']])) {
        $tour['cover_image'] = 'assets/images/tours/' . $imageMap[$tour['slug']];
        $tour['gallery_images'] = json_encode([$tour['cover_image']]);
    } else {
        $tour['cover_image'] = 'assets/images/tours/sigiriya_rock.png';
        $tour['gallery_images'] = json_encode([$tour['cover_image']]);
    }
    
    $tours[] = $tour;
}

return $tours;
