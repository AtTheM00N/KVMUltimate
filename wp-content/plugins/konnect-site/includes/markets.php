<?php
if (!defined('ABSPATH')) exit;

function kvm_industries() {
    return [
        'healthcare' => [
            'name' => 'Healthcare',
            'summary' => 'Help patients find the right clinic, check practical details and request an appointment with the right team.',
            'problem' => 'Patients often need a simple answer before they call. Which branch offers this service, who is available and what should they bring?',
            'scope' => ['Location pages with accurate services, hours and directions', 'Practitioner and service information reviewed by the clinic', 'Appointment requests routed to the right desk'],
            'method' => 'Follow the journey from a local search to a confirmed appointment. Ask reception which questions come up most, give each answer a clear home and keep the initial enquiry focused on scheduling.',
            'example' => 'A patient looking for an evening consultation can compare two branches, check the timetable and choose the correct reception number without opening several profiles.',
            'faq' => ['Where should we start with multiple branches?' => 'List each location, its actual services and its booking route. Fix mismatched information before adding more traffic.'],
            'related' => ['local-seo', 'wordpress-development', 'crm-integration'],
        ],
        'ecommerce' => [
            'name' => 'Ecommerce',
            'summary' => 'Connect product searches and paid campaigns to a store where customers can compare options and complete a purchase.',
            'problem' => 'A shopper clicks an advert for one item and lands in a catalogue of hundreds. Finding the right colour, size or delivery option becomes another search.',
            'scope' => ['Collection pages built around shopping needs', 'Campaign destinations that match the promoted item', 'Product and checkout journeys reviewed together'],
            'method' => 'Choose one category, check stock and margin constraints, and follow the path from discovery to payment. Review which queries lead to product views, which products enter carts and where buyers leave.',
            'example' => 'A seasonal sale can use a single collection of available stock, product-specific adverts and delivery information that stays consistent through checkout.',
            'faq' => ['Should we start with ads or the storefront?' => 'Check stock availability, product details and checkout first. Then choose the campaign that can send the right buyer to that experience.'],
            'related' => ['ecommerce-seo', 'ecommerce-website-development', 'meta-ads-management'],
        ],
        'education' => [
            'name' => 'Education',
            'summary' => 'Give prospective students a way to compare programmes, check eligibility and take the next step before an intake closes.',
            'problem' => 'Fees, deadlines and course requirements can be scattered across brochures, admissions notices and social posts. Applicants need one reliable place to check.',
            'scope' => ['Programme pages with comparable course information', 'Content calendar aligned with intake dates', 'Enquiries organised by programme and application stage'],
            'method' => 'Start with the admissions calendar and questions from the last intake. Match each question to a programme page, plan reminders around decisions and agree who receives applications.',
            'example' => 'An applicant comparing full-time and weekend study can review attendance, cost and eligibility side by side before requesting a counselling session.',
            'faq' => ['What happens between intakes?' => 'Keep useful course information available, mark closed applications clearly and offer a way to ask about the next intake.'],
            'related' => ['content-marketing', 'google-ads-management', 'crm-integration'],
        ],
        'restaurants-hospitality' => [
            'name' => 'Restaurants & Hospitality',
            'summary' => 'Turn local discovery into a visit by making menus, opening hours, directions and reservations easy to find on a phone.',
            'problem' => 'A guest sees a dish on social media, then finds an old menu and an unanswered phone number. The gap between interest and a booking can be small enough to fix in one visit.',
            'scope' => ['Location listings and mobile menu paths', 'Photography briefs and an events calendar', 'Direct links to the correct reservation channel'],
            'method' => 'Trace a guest journey with the front-of-house team. Check how offers appear on social, how visitors reach the right venue and what happens when the last table is booked.',
            'example' => 'For a weekend brunch, connect the announcement to the menu, date, venue and available booking slots. Replace the offer once the event ends.',
            'faq' => ['Can we keep our reservation provider?' => 'Yes, if it supports a direct booking destination. Check the venue and date on the handoff so guests know where they are booking.'],
            'related' => ['social-media-management', 'local-seo', 'graphic-design'],
        ],
        'real-estate' => [
            'name' => 'Real Estate',
            'summary' => 'Help buyers narrow a shortlist by location, property type and availability, then arrange a useful conversation or site visit.',
            'problem' => 'A general lead form gives agents little context. A buyer who asked about one development can end up explaining the same preferences on several calls.',
            'scope' => ['Project pages with current availability and location details', 'Search campaigns organised by development or buyer need', 'Visit requests assigned to the right agent'],
            'method' => 'Agree who maintains each listing, review common buyer questions and identify what the agent needs before a viewing. Connect the enquiry to the relevant project and track the next action.',
            'example' => 'A buyer comparing two developments can review floor plans and commute details, select a project and request a visit with that project already attached.',
            'faq' => ['How do we handle a sold-out development?' => 'Update the availability, pause promotion and point visitors to a clearly identified alternative when one exists.'],
            'related' => ['google-ads-management', 'wordpress-development', 'workflow-automation'],
        ],
    ];
}

function kvm_guides() {
    return [
        'plan-a-month-of-social-content' => [
            'title' => 'How to plan a month of social content from customer questions',
            'summary' => 'Use questions from your inbox to decide what to publish, who should review it and what to look for after each post.',
            'service' => 'social-media-management',
            'sections' => [
                'Start with the last ten conversations' => 'Copy the questions into a working document, leaving out names and personal details. Group similar questions together. If people repeatedly ask how a product fits, the size guide may deserve a demonstration before the next launch announcement.',
                'Give each week a job' => 'For a clothing store, the first week might show how to measure a garment. The second compares two fits. The third shows the same cut on different people. The fourth answers the return question that makes a first purchase feel risky.',
                'Write the brief before designing the post' => 'For each idea, write down the question, the answer, the asset you need, the person who can check it and the action a reader can take. A fit comparison needs two samples, a reviewer who knows the range and a link to the size guide.',
                'Look at the next conversation' => 'After publishing, check saves, clicks to the guide and follow-up questions. If shoppers still ask where to measure, reshoot that step. If they now ask about fabrics, you have a starting point for next month.',
            ],
        ],
        'choose-a-campaign-landing-page' => [
            'title' => 'Where should your ad send a customer?',
            'summary' => 'Choose between a product page, a comparison and an enquiry form by looking at the promise in the advert.',
            'service' => 'google-ads-management',
            'sections' => [
                'Read the advert without looking at the website' => 'Write down what someone would expect to see after clicking. An advert for a Saturday course suggests a date, time, location and way to enrol. A general page listing every subject gives that reader another task.',
                'Match the destination to the decision' => 'A specific model belongs on a product page with stock and delivery information. A choice between models belongs on a comparison. A bespoke project usually needs a short explanation of what affects scope before a request for contact details.',
                'Walk the route on a phone' => 'Open the page from the actual placement. Check the first heading against the advert, find the price or essential conditions and follow the next action. If the page switches to a booking provider, confirm it carries the right service or location.',
                'Review lead quality with the person who responds' => 'Ask which enquiries were a good fit and where expectations differed. If several people expected an evening course, update the advertisement and landing page together. Review the next group of enquiries before changing another variable.',
            ],
        ],
        'check-a-local-service-page' => [
            'title' => 'A practical review for a local service page',
            'summary' => 'Follow a customer from a map listing through to a call or appointment and find the details that can interrupt a visit.',
            'service' => 'local-seo',
            'sections' => [
                'Choose one branch and one task' => 'Imagine arriving for the first time on a Saturday. Start with the public listing and follow its website link. Confirm the page names the branch, lists Saturday hours and says whether the service needs an appointment.',
                'Compare the details people rely on' => 'Check the phone number, entrance, directions and available services against information from the branch itself. A shared switchboard can work if the page explains how to reach the right desk.',
                'Make the next step specific' => 'Open the booking link on a phone. If it opens a list of branches, look for a direct link to the right location. If booking happens by phone, show the hours when someone can answer.',
                'Leave a record for the next review' => 'Record the page, the listing, who confirmed the information and when it should be checked again. Assign changes to an owner before a move, seasonal closure or timetable update.',
            ],
        ],
    ];
}
