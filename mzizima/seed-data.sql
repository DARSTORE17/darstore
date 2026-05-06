-- Mzizima Tours & Events - Seed Data for Testing
-- This data is for testing purposes and can be managed entirely through the admin panel

USE mzizima_tours;

-- Clear existing test data (keep structure)
DELETE FROM bookings WHERE id > 0;
DELETE FROM gallery WHERE id > 0;
DELETE FROM events WHERE id > 0;
DELETE FROM portfolio WHERE id > 0;
DELETE FROM packages WHERE id > 0;
DELETE FROM ads WHERE id > 0;
DELETE FROM notifications WHERE id > 0;
DELETE FROM event_wishes WHERE id > 0;
DELETE FROM team_members WHERE id > 0;
DELETE FROM policies WHERE id > 0;
DELETE FROM destinations WHERE id > 0;
DELETE FROM site_settings WHERE setting_key IS NOT NULL;

-- ===============================================
-- GALLERY - Tanzanian Attractions & Experiences
-- ===============================================
INSERT INTO gallery (title, description, file_name, category, media_type) VALUES
('Mount Kilimanjaro Summit', 'Breathtaking view from Africa''s highest peak at sunrise', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Mlima%20Kilimanjaro.jpg', 'wildlife', 'image'),
('Serengeti National Park Safari', 'Witness the Great Migration and diverse wildlife in their natural habitat', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg', 'wildlife', 'image'),
('Zanzibar Stone Town', 'Historic architecture and vibrant streets of the UNESCO World Heritage site', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg', 'culture', 'image'),
('Ngorongoro Crater', 'The world''s largest inactive volcanic crater teeming with wildlife', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20safari%20tour.jpg', 'wildlife', 'image'),
('Dar es Salaam Beaches', 'Pristine coastal shores perfect for relaxation and water activities', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Pongwe%20Beach%20Zanzibar.jpg', 'beach', 'image'),
('Spice Market Tour', 'Authentic Zanzibar spice trading experience with local merchants', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Fruits%20market%20in%20Zanzibar.jpg', 'culture', 'image'),
('Lake Tanganyika', 'One of Africa''s deepest freshwater lakes with stunning scenery', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Beach%20at%20Zanzibar.jpg', 'beach', 'image'),
('Maasai Cultural Village', 'Immersive experience with Maasai communities and traditional practices', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Kariakoo%20Market.jpg', 'culture', 'image'),
('Tarangire National Park', 'Ancient elephant herds and baobab trees in a stunning landscape', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20%28Serengeti%20National%20Park%29%20Safari%20vehicle%20%2821113135729%29.jpg', 'wildlife', 'image'),
('Pemba Island Diving', 'World-class scuba diving with pristine coral reefs and marine life', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Nungwi-Beach-Zanzibar.jpg', 'beach', 'image'),
('Corporate Conference Setup', 'Modern event staging with professional lighting and sound', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg', 'modern_luxury_life', 'image'),
('Wedding Reception Decor', 'Elegant seaside wedding setup with Tanzanian flair', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg', 'modern_luxury_life', 'image'),
('Skyline Chef''s Table', 'Private rooftop dining with refined plating, candlelit styling, and city-view hosting.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg', 'modern_luxury_life', 'image'),
('VIP Launch Reception', 'A polished launch-night experience with guest arrival flow, statement staging, and premium ambience.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg', 'modern_luxury_life', 'image'),
('Signature Luxury Hosting', 'Curated luxury hosting with elegant lounge styling, premium service flow, and brand-forward presentation.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg', 'modern_luxury_life', 'image');

-- ===============================================
-- EVENTS - Upcoming Experiences
-- ===============================================
INSERT INTO events (title, location, event_date, description, image) VALUES
('Great Migration Safari Adventure', 'Serengeti National Park', '2026-06-15', 'Experience the iconic Great Migration with expert guides, camping under stars, and exclusive wildlife photography opportunities. Includes 5 days/4 nights accommodations, all meals, and certified safari guide.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg'),
('Kilimanjaro Summit Trek', 'Mount Kilimanjaro', '2026-07-20', 'Conquer Africa''s highest peak via the Machame Route. Professional mountaineers, altitude guides, and porters included. 6 days of acclimatization trekking with full support and meals provided daily.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Mlima%20Kilimanjaro.jpg'),
('Zanzibar Spice Island Getaway', 'Zanzibar Archipelago', '2026-08-10', 'Three-day immersive journey through Zanzibar''s historic Stone Town, spice markets, and pristine beaches. Includes guided city tours, local cooking class, and beachfront dining experiences.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Fruits%20market%20in%20Zanzibar.jpg'),
('Ngorongoro Crater Safari', 'Ngorongoro Conservation Area', '2026-09-05', 'Descend into the world''s largest inactive volcanic crater to encounter dense wildlife populations. Guided safari drives, crater-edge picnic, and expert naturalist commentary included.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20safari%20tour.jpg'),
('Coastal Sunset Cruise & Dinner', 'Dar es Salaam Harbor', '2026-06-22', 'Romantic sunset cruise along Dar es Salaam coast with three-course dinner, live Swahili music, and stunning ocean views. Perfect for couples and small groups.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Pongwe%20Beach%20Zanzibar.jpg'),
('Maasai Warriors Cultural Exchange', 'Arusha Region', '2026-07-10', 'Full-day immersion with Maasai communities. Learn traditional crafts, participate in ceremonial activities, support local artisans through direct purchases, and share meals with host families.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Kariakoo%20Market.jpg'),
('Lake Tanganyika Kayaking Adventure', 'Kigoma District', '2026-08-25', 'Paddle through pristine freshwater lake with fishing village visits, sunset kayaking, and beachfront camping. Suitable for intermediate paddlers. Includes all equipment and certified instructors.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Beach%20at%20Zanzibar.jpg'),
('Tarangire National Park Photography Safari', 'Tarangire NP', '2026-07-28', 'Specialized 4-day photography safari capturing baobab trees, elephant herds, and golden hour wildlife moments. Expert wildlife photographer guides and small group sizes for optimal positioning.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20%28Serengeti%20National%20Park%29%20Safari%20vehicle%20%2821113135729%29.jpg');

-- ===============================================
-- PORTFOLIO - Past Successful Events
-- ===============================================
INSERT INTO portfolio (title, category, event_date, description, image) VALUES
('Corporate Annual Summit 2025', 'Corporate Experience', '2025-11-15', 'Hosted 200+ executives from regional offices. Multi-day summit with keynote speakers, team-building activities, gala dinner, and branded merchandise. Delivered flawless logistics and 98% attendee satisfaction rating.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg'),
('Luxury Destination Wedding', 'Wedding Planning', '2025-10-20', 'Beachfront wedding for 150 guests with full coordination from engagement through honeymoon planning. Custom decor, catering for 200+, live band, and photography coverage. Voted "Best Coastal Wedding 2025".', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg'),
('Technology Conference 2025', 'Corporate Experience', '2025-09-10', 'Organized tech conference with 500 attendees, 30 speakers, exhibition booths, and networking sessions. Handled registration, audio/visual production, hospitality, and post-event follow-up.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg'),
('Community Cultural Festival', 'Festival Planning', '2025-08-05', 'Curated outdoor festival featuring local artists, food vendors, children''s activities, and live performances. Managed 5,000+ attendees, vendor coordination, safety protocols, and sponsorship logistics.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Fruits%20market%20in%20Zanzibar.jpg'),
('Private Safari Expedition', 'Tour Experience', '2025-07-18', 'Customized 10-day safari for VIP family of 8. Coordinated private guides, luxury camp accommodations, helicopter transfer, meal planning, and wildlife photography mentoring.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg'),
('Hotel Grand Opening Event', 'Corporate Experience', '2025-06-12', 'Orchestrated launch event for 5-star resort with 400 guests, media coverage, local government attendance, ribbon cutting ceremony, and exclusive property tours.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Pongwe%20Beach%20Zanzibar.jpg'),
('Executive Team Retreat', 'Corporate Experience', '2025-05-25', 'Multi-day retreat for C-suite executives with strategic planning sessions, team-building activities, fine dining, spa services, and cultural excursions to local sites.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg'),
('Charity Gala Fundraiser', 'Fundraising Event', '2025-04-08', 'Black-tie gala raising TZS 50 million for education initiatives. Auction management, celebrity attendee coordination, catering for 300, live entertainment, and donation tracking.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg');

-- ===============================================
-- PACKAGES - Tour & Event Offerings
-- ===============================================
INSERT INTO packages (title, type, price, duration, summary, description, features, image) VALUES
('Serengeti 5-Day Safari', 'tour', 'From TZS 2,800,000', '5 Days / 4 Nights', 'Experience the Great Migration with expert guides and luxury camping', 'Our flagship safari package includes full Great Migration viewing opportunities, daily game drives, expert naturalist guides, and accommodations in premier safari camps. Perfect for wildlife enthusiasts and photographers.', 'Daily game drives, professional guide, camping accommodations, all meals, park fees, binoculars provided', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg'),
('Kilimanjaro Machame Route', 'adventure', 'From TZS 2,200,000', '6 Days / 5 Nights', 'Climb Africa''s highest peak with professional support team', 'Technical trek suitable for experienced hikers. Includes acclimatization days, high-altitude guides, porter support, pre-trek briefings, and post-trek celebration. Success rate over 90%.', 'Mountain guides, porters, camping, all meals, oxygen supplements, summit night vigil', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Mlima%20Kilimanjaro.jpg'),
('Zanzibar Island Escape', 'tour', 'From TZS 1,400,000', '4 Days / 3 Nights', 'Cultural immersion, beaches, and historic exploration', 'Combine Stone Town heritage exploration with pristine beach relaxation. Includes guided city tours, spice market experience, cooking classes, and beachfront accommodations with meal plans.', 'Hotel accommodations, guided tours, cooking class, spice market visit, meals included, airport transfers', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Fruits%20market%20in%20Zanzibar.jpg'),
('Corporate Event Hosting', 'luxury', 'From TZS 3,500,000', 'Full Day / Multi-Day', 'Premium event coordination and execution services', 'Complete end-to-end event management including venue selection, logistics coordination, catering liaison, timeline management, and on-site production supervision. Customizable for conferences, galas, and celebrations.', 'Venue coordination, vendor management, timeline coordination, on-site supervision, guest management, contingency planning', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg'),
('Ngorongoro Crater Day Trip', 'tour', 'From TZS 850,000', '1 Day', 'Visit the world''s largest inactive volcano crater', 'Full-day excursion into the Ngorongoro Crater with wildlife viewing, guided walks, traditional lunch, and scenic photography stops. Easy accessibility for families and less experienced trekkers.', 'Professional guide, 4x4 vehicle, lunch, snacks, entrance fees, binoculars', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Tanzania%20safari%20tour.jpg'),
('Destination Wedding Planning', 'luxury', 'Custom Pricing', 'Varies', 'Full wedding coordination and execution', 'From engagement through honeymoon arrangement. Includes venue sourcing, catering coordination, decor design, guest logistics, timeline management, photography, and vendor supervision for stress-free celebrations.', 'Venue sourcing, catering coordination, decor design, guest management, photography liaison, vendor coordination, timeline management', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg'),
('Maasai Cultural Immersion', 'tour', 'From TZS 750,000', '2 Days / 1 Night', 'Live with and learn from Maasai communities', 'Authentic cultural experience including village tours, traditional craft learning, ceremonial participation, and homestay dinners. Portion of proceeds supports local education initiatives.', 'Homestay accommodations, meals, guide services, craft workshops, ceremonial participation, community visits', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Kariakoo%20Market.jpg'),
('Photography Safari Expedition', 'adventure', 'From TZS 3,200,000', '6 Days / 5 Nights', 'Specialized safari for photography enthusiasts', 'Small group (max 6 photographers) with expert wildlife photographer guides. Multiple daily drives, golden hour positioning, species identification, and editing workshops included.', 'Expert photography guide, small group guarantee, multiple drives daily, editing workshop, wildlife identification course', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg');

-- ===============================================
-- ADS - Promo Campaigns
-- ===============================================
INSERT INTO ads (title, summary, cta_label, cta_url, image, is_active, sort_order) VALUES
('Serengeti Migration Special', 'Book a premium safari window with guided game drives, curated lodge stays, and photography-friendly timing.', 'Book Safari', '#booking', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg', 1, 1),
('Luxury Wedding Season Offer', 'Celebrate with elegant decor coordination, guest flow support, and seamless destination planning.', 'Plan Event', '#contact', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg', 1, 2);

-- ===============================================
-- NOTIFICATIONS - Site Alerts
-- ===============================================
INSERT INTO notifications (title, message, link_label, link_url, is_active, sort_order) VALUES
('Now Booking', 'June to September safari dates and year-end event weekends are open for reservations.', 'Reserve now', '#booking', 1, 1),
('Travel Update', 'Airport pickup, city hosting, and Zanzibar extensions can be added to most packages on request.', 'Ask our team', '#contact', 1, 2);

-- ===============================================
-- EVENT WISHES - Greetings
-- ===============================================
INSERT INTO event_wishes (name, occasion, message, badge, image, is_active, sort_order) VALUES
('Amina & Joseph', 'Wedding Celebration', 'Wishing you a joyful beginning, beautiful memories, and a celebration filled with love and elegance.', 'Best Wishes', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Wedding%20Decor%20Image.jpg', 1, 1),
('Safari Explorers Group', 'Adventure Send-Off', 'Have an unforgettable journey across Tanzania with amazing wildlife moments and smooth travel all the way.', 'Safe Travels', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg', 1, 2);

-- ===============================================
-- TEAM MEMBERS - Staff Profiles
-- ===============================================
INSERT INTO team_members (name, role, bio, image, sort_order) VALUES
('Amina Hassan Mussa', 'Lead Tour Consultant', 'With 12 years of experience in East African tourism, Amina specializes in crafting personalized itineraries that blend adventure, culture, and comfort. Her passion for Tanzania''s natural beauty and diverse communities ensures every guest experiences authentic connections and unforgettable moments.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Portrait%20of%20woman.jpg', 1),
('Kelvin Dotto', 'Events Producer & Coordinator', 'Kelvin brings 10 years of professional event production experience. He manages complex logistics, vendor coordination, and on-site execution for events ranging from intimate gatherings to conferences with 500+ attendees. His attention to detail ensures seamless event flow and guest satisfaction.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20classic%20portrait.jpg', 2),
('Neema Joseph Mwale', 'Client Experience Manager', 'Neema is the heart of our customer service team. With 8 years in hospitality management, she ensures every client receives personalized attention from booking through follow-up. Fluent in English, Swahili, and French, Neema bridges cultural communication beautifully.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Woman%20photo.jpg', 3),
('Hassan Kimani', 'Senior Safari Guide', 'Hassan has guided over 5,000 international guests across Tanzania''s parks. His expertise in wildlife behavior, ecology, and conservation combined with infectious enthusiasm makes every safari educational and thrilling. Certified naturalist and wilderness first responder.', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Man%20light%20portrait.jpg', 4);

-- ===============================================
-- POLICIES - Terms & Conditions
-- ===============================================
INSERT INTO policies (title, summary, sort_order) VALUES
('Cancellation Policy', 'Guests may cancel up to 30 days before their experience for full refund. Cancellations 14-29 days prior receive 50% refund. Cancellations within 14 days are non-refundable. Force majeure circumstances receive special consideration.', 1),
('Safety & Health Requirements', 'All guests must be in good physical health. Certain activities have age or fitness restrictions. Travel insurance is strongly recommended. Vaccinations as per WHO guidelines for Tanzania are required. COVID-19 protocols are in effect as per government mandates.', 2),
('Environmental Commitment', 'Mzizima Tours is committed to sustainable tourism practices. We limit group sizes, respect wildlife distances per national park regulations, and support conservation initiatives. Guests are expected to follow Leave No Trace principles and park guidelines.', 3),
('Booking Terms & Conditions', 'Bookings are confirmed upon payment of 40% deposit. Final payment is due 21 days before experience date. All prices are in Tanzanian Shillings (TZS). Discounts available for groups of 10+. Airport transfers can be arranged for additional fee.', 4),
('Accessibility & Special Needs', 'We accommodate guests with disabilities and special requirements. Please inform us at booking. Some activities have limitations - we provide alternatives. Accessible vehicles and guides trained in special needs support are available upon request.', 5),
('Photography & Media Usage', 'Guests retain rights to personal photos. Mzizima Tours may use photos for marketing unless opted out at booking. Professional photography services available for events and safaris. Video recording policies vary by location and activity.', 6),
('Weather & Activity Changes', 'Activities may be postponed due to severe weather or safety concerns. Alternative dates or activities will be offered. Refunds issued only if no alternative is acceptable. Guides make final safety decisions on all activities.', 7),
('Food & Dietary Requirements', 'We accommodate vegetarian, vegan, and allergenic diets with 48-hour notice. Religious dietary requirements can be arranged. International meals for some tours may include local cuisine - we provide balanced international/local meal options.', 8);

-- ===============================================
-- CONTENT SETTINGS - Homepage and Contact
-- ===============================================
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_logo', ''),
('hero_eyebrow', 'Curated travel and event experiences'),
('hero_title', 'Discover Tanzania beautifully. Host memorable events confidently.'),
('hero_description', 'Mzizima Tours & Events blends local insight, polished coordination, and warm hospitality to deliver unforgettable tours, destination experiences, celebrations, and corporate gatherings.'),
('hero_image', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg'),
('hero_video', 'https://commons.wikimedia.org/wiki/Special:FilePath/Elephants%20Grazing%20in%20Ngorongoro.webm'),
('about_title', 'Built around people, places, and polished experiences'),
('about_description', 'Mzizima Tours & Events is a dynamic hospitality and experience company serving clients who want both professional coordination and authentic local insight. We combine tourism expertise with event execution to help people explore, celebrate, and connect with confidence.'),
('contact_office', 'Kariakoo, Dar es Salaam, Tanzania'),
('contact_phone', '+255 712 345 678'),
('contact_email', 'info@mzizimatours.com'),
('whatsapp_number', '255712345678'),
('whatsapp_message', 'Hello Mzizima Tours & Events'),
('facebook_url', ''),
('instagram_url', ''),
('linkedin_url', ''),
('tiktok_url', ''),
('map_query', 'Tanzania');

-- ===============================================
-- DESTINATIONS - Potential Areas for Tours & Events
-- ===============================================
INSERT INTO destinations (title, region, category, summary, map_query, highlights, image, sort_order) VALUES
('Stone Town & Zanzibar Beaches', 'Zanzibar', 'tour', 'Perfect for honeymoon escapes, cultural walks, spice tours, and luxury island stays.', 'Stone Town Zanzibar', 'Stone Town tours, beach hotels, dhow sunset cruises, spice farms', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Darajani%20Market%20in%20Zanzibar.jpg', 1),
('Serengeti & Ngorongoro Safari Circuit', 'Northern Tanzania', 'tour', 'Ideal for wildlife safaris, photography expeditions, and premium guided itineraries.', 'Serengeti National Park', 'Game drives, migration season, crater excursions, lodge coordination', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Safari%20Tanzania.jpg', 2),
('Dar es Salaam Event & Coastal Hosting', 'Dar es Salaam', 'event', 'Strong for conferences, launches, beach events, team retreats, and executive hosting.', 'Dar es Salaam Tanzania', 'Conference venues, waterfront dinners, airport access, city logistics', 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Conference%20Hall%20%282716310717%29.jpg', 3);

-- ===============================================
-- TEST BOOKINGS - Sample Customer Requests
-- ===============================================
INSERT INTO bookings (name, email, phone, service_type, event_date, guests, message) VALUES
('John Smith', 'john.smith@email.com', '+1-555-0123', 'Serengeti Safari', '2026-07-15', 4, 'Interested in Great Migration tour for family of 4. Children ages 10 and 12. Need accessible accommodations.'),
('Sarah Johnson', 'sarah.j@email.com', '+44-20-7946', 'Wedding Planning', '2026-09-10', 150, 'Planning destination wedding in Zanzibar. Need full coordination from venue to reception. Budget is flexible for premium service.'),
('David Chen', 'dchen@techcompany.com', '+86-10-1234', 'Corporate Event', '2026-08-20', 200, 'Annual company retreat. Need accommodation for 200 staff, team-building activities, and gala dinner. Three-day event.'),
('Amara Okafor', 'amara.o@travel.com', '+234-803-456', 'Photography Safari', '2026-07-20', 6, 'Professional photographer group. Need expert guide, multiple daily drives, and small group guarantee. Two-week extension possible.'),
('Linda Martinez', 'linda.m@outlook.com', '+34-91-555', 'Kilimanjaro Trek', '2026-08-10', 2, 'Climbing Kilimanjaro with my spouse. We''re experienced hikers. Need challenge but safe route. Budget: high-end.'),
('Ahmed Hassan', 'ahmed.hassan@mail.tz', '+255-784-567', 'Honeymoon Package', '2026-06-14', 2, 'Recently married. Want romantic 7-day experience combining beach and adventure. Mix of relaxation and activities.'),
('Rebecca Thompson', 'rebecca.t@ngo.org', '+1-202-555', 'Cultural Tour', '2026-09-20', 25, 'NGO team building trip. Focus on cultural exchange and community support. Small group educational tour.'),
('Marco Rossi', 'marco.rossi@company.it', '+39-06-4567', 'Corporate Conference', '2026-10-05', 350, 'International conference. Need modern venue, AV support, catering, and accommodation coordination for international guests.');

-- ===============================================
-- COMPLETE
-- ===============================================
-- To run this seed data:
-- 1. Open phpMyAdmin or MySQL client
-- 2. Select mzizima_tours database
-- 3. Paste this entire SQL script
-- 4. Execute
-- 
-- Default admin credentials:
-- Username: admin
-- Password: Admin@123
--
-- Admin login: http://localhost/devid/mzizima/admin/login.php
-- All data can be managed (Create, Read, Update, Delete) through the admin panel
