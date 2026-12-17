SET NAMES utf8mb4;

INSERT INTO settings (k,v) VALUES
('site_name','BAZAR360'),
('tagline_bn','আপনার সম্পূর্ণ কেনাকাটার সমাধান'),
('tagline_en','Your complete shopping solution'),
('slogan_bn','নিজের এলাকার বাজার এখন ঘরে বসেই'),
('slogan_en','Your own area''s bazar, now from home'),
('meta_title','BAZAR360 — বাজারদর, কিনে দিন ও ডেলিভারি'),
('meta_description','BAZAR360 — যাচাই করা বাজারদর, কিনে দিন সেবা ও ডেলিভারি। পাইলট: ভেড়ামারা — সারা বাংলাদেশে সম্প্রসারণ চলছে। মানুষের আয় বাড়ানো, জীবন সহজ করা।'),
('logo','images/logo.jpg'),
('theme_color','#0b6b3a'),
('area_bn','ভেড়ামারা'),
('area_en','Bheramara'),
('pilot_bn','ভেড়ামারা, কুষ্টিয়া — পাইলট এলাকা'),
('pilot_en','Bheramara, Kushtia — pilot area'),
('drawer_foot_bn','পাইলট: ভেড়ামারা, কুষ্টিয়া — সারা বাংলাদেশের জন্য তৈরি হচ্ছে।'),
('drawer_foot_en','Pilot: Bheramara, Kushtia — being built for all of Bangladesh.'),
('markets_title_bn','ভেড়ামারার বাজার'),
('markets_title_en','Bheramara markets'),
('markets_sub_bn','উপজেলা: ভেড়ামারা, জেলা: কুষ্টিয়া — পাইলট এলাকায় {n}টি বাজার।'),
('markets_sub_en','Upazila: Bheramara, District: Kushtia — {n} markets in the pilot area.'),
('market_photo_note_bn','ছবি: ভেড়ামারা বাজারের মাঠের ছবি — প্রতিটি বাজারের নিজস্ব ছবি নয়।'),
('market_photo_note_en','Photos: field photos from Bheramara bazar — not each market''s own photo.'),
('default_market','5'),
('offer_market','2'),
('observer_discount_pct','5'),
('offer_badge_pct','1'),
('report_points','5'),
('delivery_points','10'),
('welcome_coupon_bn','স্বাগতম: ৳৩ পর্যন্ত ছাড় + ডেলিভারি ভাউচার'),
('welcome_coupon_en','Welcome: up to ৳3 off + delivery voucher'),
('default_lang','en'),
('show_welcome_popup','1'),
('support_phone',''),
('support_email','dev.mehedi65@gmail.com'),
('facebook_url',''),
('bkash_number',''),
('rocket_number',''),
('upay_number',''),
('buy_coupon_strip_bn','🎟️ নতুন কুপন আসছে'),
('buy_coupon_strip_en','🎟️ New coupons coming'),
('bfm_fee_instant','80'),
('bfm_fee_express','50'),
('medicine_fee','60'),
('footer_note_bn',''),
('footer_note_en',''),
('delivery_fee','60'),
('auto_verify_reports','0'),
('shop_auto_approve','0'),
('product_moderation','0'),
('secondhand_moderation','0'),
('jobs_moderation','1'),
('home_sections','search,features,voucher,markets,jobs,food,products,foryou,offers,bestdeals,secondhand,ad');

INSERT INTO notices (placement,title_bn,title_en,body_bn,body_en,image,bg,link,sort,active) VALUES
('trust','যাচাইকৃত দাম','Verified prices','','','','✓','',0,1),
('trust','একদিনে ডেলিভারি','One-day delivery','','','','⚡','',1,1),
('trust','COD বিকাশ পেমেন্ট','COD bKash payment','','','','৳','',2,1),
('trust','২৪ ঘণ্টার মধ্যে ডেলিভারি','Delivery within 24 hours','','','','🕐','',3,1),
('trust','ইনস্ট্যান্ট ডেলিভারি','Instant delivery','','','','🚀','',4,1),
('trust','এক উপজেলা ডেলিভারি','One-upazila delivery','','','','📍','',5,1),
('home_ad','কলেজ বাজারের দামে ৫% ছাড়','5% off at College Bazar rates','অবজারভার রেটে কিনুন — আজকের দাম।','Buy at the observer rate — today''s prices.','','','prices',0,1),
('prices_ad','কলেজ বাজারের দামে ৫% ছাড়','5% off at College Bazar rates','অবজারভার রেটে কিনুন — আজকের দাম।','Buy at the observer rate — today''s prices.','','','prices',0,1),
('prices_ad','দাম জানান, পয়েন্ট পান','Report a price, earn points','ছবিসহ যাচাইয়ের পর +৫ পয়েন্ট','+5 points after verification with a photo','','','report',1,1),
('buy_banner','প্রথম অর্ডারে ছাড়','Discount on your first order','কুপন বসিয়ে ছাড় নিন','Apply a coupon and save','','linear-gradient(150deg,#043d1e,#0b6b3a)','',0,1),
('buy_banner','সাপ্তাহিক বাজার','Weekly bazar','সাপ্তাহিক / মাসিক লিস্ট সেভ রাখুন — সময় এলে অ্যাপেই মনে করিয়ে দেওয়া হবে','Save weekly / monthly lists — the app reminds you when it is time','','linear-gradient(150deg,#065c2d,#0e7a45)','',1,1),
('buy_banner','অফার','Offers','৳১,০০০+ অর্ডারে কুপন','Coupons on ৳1,000+ orders','','linear-gradient(150deg,#7a4b00,#c27c0e)','',2,1),
('medicine_banner','২৪–৩০ ঘণ্টায় ওষুধ ডেলিভারি','Medicine delivery in 24–30 hours','যে ওষুধ লাগবে অর্ডার করুন','Order any medicine you need','images/pharmacy.jpg','','',0,1),
('medicine_banner','প্রেসক্রিপশনের ছবি দিলেই হবে','Just send a photo of the prescription','ক্যামেরা বা গ্যালারি — যেভাবে খুশি','Camera or gallery — your choice','','linear-gradient(150deg,#043d1e,#0b6b3a)','',1,1),
('medicine_banner','দাম জানার পর পেমেন্ট','Pay after you know the price','অগ্রিম পেমেন্টেই অর্ডার হবে','Advance payment confirms the order','','linear-gradient(150deg,#065c2d,#0e7a45)','',2,1),
('medicine_banner','ডাক্তারের পরামর্শ ছাড়া ওষুধ খাবেন না','Never take medicine without a doctor''s advice','নিজে থেকে ওষুধ বদলাবেন না','Do not change your medicine on your own','','linear-gradient(150deg,#0b3d2e,#146b4d)','',3,1),
('medicine_banner','ওষুধ শিশুদের নাগালের বাইরে রাখুন','Keep medicines out of children''s reach','ঠান্ডা ও শুকনো জায়গায় রাখুন','Store in a cool, dry place','','linear-gradient(150deg,#043d1e,#0b6b3a)','',4,1),
('medicine_banner','প্রেসক্রিপশন অনুযায়ী ডোজ শেষ করুন','Finish the dose as prescribed','ডোজ বাদ দেবেন না','Do not skip doses','','linear-gradient(150deg,#065c2d,#0e7a45)','',5,1),
('parcel_review','রাজিবের আম্মু রাজিবকে শীতের পিঠা পাঠিয়েছে — রাজিব পেয়ে গেছে।','Rajib''s mother sent him winter pitha — Rajib got it.','','','images/parcel-pitha.jpg','','',0,1),
('parcel_review','গোলাম তার খালার বাসায় গুড় পাঠিয়েছে — কোনো ঝামেলা ছাড়াই।','Golam sent gur to his aunt''s house — without any hassle.','','','images/parcel-gur.jpg','','',1,1),
('top_alert','ভেড়ামারায় পাইলট চলছে — আজই অর্ডার করুন!','Pilot running in Bheramara — order today!','','','','','',0,0);

INSERT INTO features (name_bn,name_en,icon,tint,link,sort) VALUES
('বাজার','Bazar','🛒','tint-green','marketplace',0),
('ঔষধ ডেলিভারি','Medicine Delivery','💊','tint-blue','medicine',1),
('রেসিপি বাজার','Recipe Bazar','🍲','tint-amber','buy',2),
('ফুড ও রেস্টুরেন্ট','Food & Restaurants','🍔','tint-brown','food',3),
('হোম টু হোম','Home to Home','🏠','tint-brown','parcel',4),
('কিনে দিন','Buy For Me','🛍️','tint-teal','buy',5),
('দাম জানান','Report Price','👁️','tint-rose','report',6),
('মাসিক বাজার','Monthly Bazar','🗓️','tint-green','lists',7);

INSERT INTO markets (name_bn,name_en,union_name,market_type,note,photo,sort) VALUES
('আড়কান্দি','Arkandi','বাহাদুরপুর ইউনিয়ন','','','images/market-1000024579_26_kgbz.jpg',0),
('কলেজ বাজার','College Bazar','','','','images/market-1000024591_14_9se1.jpg',1),
('কুচিয়ামোড়া ১ নং','Kuchiamora 1 No.','বাহাদুরপুর ইউনিয়ন','পান হাট','','images/market-1000024580_25_sspj.jpg',2),
('কুচিয়ামোড়া ২ নং','Kuchiamora 2 No.','বাহাদুরপুর ইউনিয়ন','পান হাট','','images/market-1000024583_22_ekxs.jpg',3),
('গোলাপনগর বাজার','Golapnagar Bazar','আংশিক বাহাদুরপুর ইউনিয়ন, প্রধানত মোকারিমপুর ইউনিয়ন','সাধারণ বাজার','দৈনিক বাজারের পাইলট প্রার্থী।','images/market-1000024600_6_l072.jpg',4),
('জুনিয়াদহ','Juniadaha','জুনিয়াদহ ইউনিয়ন','পান হাট','','images/market-1000024594_11_5gc7.jpg',5),
('ধরমপুর','Dharampur','ধর্মপুর ইউনিয়ন','তহ হাট','তহ হাটের প্রকৃতি এখনো নিশ্চিত নয়।','images/market-1000024597_8_lw1o.jpg',6),
('বাহাদুরপুর','Bahadurpur','বাহাদুরপুর ইউনিয়ন','','','images/market-1000024602_4_7pzn.jpg',7),
('মধ্যবাজার','Madhyabazar','','','প্রধান সড়কের পাশে দীর্ঘদিনের দৈনিক বাজার। দৈনিক বাজারের পাইলট প্রার্থী।','images/market-1000024595_10_48vq.jpg',8),
('মনু মার্কেট','Monu Market','','','ভেড়ামারা শহরের দৈনিক বাজার। সামনে রাস্তার ধারে ফলের দোকান — কলা ৳২৫/হালি (তাওফিকের কেনাকাটা ২০২৬-১১-১৫)।','images/market-1000024593_12_wklu.jpg',9),
('রায়টা','Rayta','','নতুন হাট','','images/market-1000024576_29_w3uv.jpg',10),
('শাপলা চত্বর','Shapla Chattar','','ফলের দোকান','শাপলাচত্বরের ফলের দোকান — ড্রাগন ফল ৳১৫০/কেজি (তাওফিকের কেনাকাটা ২০২৬-১১-১৫)।','images/market-1000024577_28_x5re.jpg',11),
('সাতবাড়িয়া','Satbaria','আংশিক ভেড়ামারা পৌরসভা ওয়ার্ড ৮, আংশিক ধর্মপুর ইউনিয়ন','পশু হাট','','images/market-1000024599_7_zd5o.jpg',12);

INSERT INTO categories (kind,name_bn,name_en,icon,sort) VALUES
('bazar','চাল','Rice','🍚',0),
('bazar','ডাল','Lentils','🫘',1),
('bazar','মাছ-মাংস','Fish','🐟',2),
('bazar','সবজি','Vegetables','🥬',3),
('bazar','ফল','Fruits','🍎',4),
('bazar','ডিম','Eggs','🥚',5),
('bazar','মসলা','Spices','🌶️',6),
('bazar','তেল-ঘি','Oil & Ghee','🧴',7),
('bazar','নিত্যপ্রয়োজনীয়','Essentials','🧂',8),
('shop','পোশাক / গার্মেন্টস','Garments','👕',0),
('shop','হোম অ্যাপ্লায়েন্স','Home Appliances','🌀',1),
('shop','ইলেকট্রনিক্স','Electronics','📺',2),
('shop','জুতা ও ফুটওয়্যার','Footwear','👟',3),
('shop','গৃহস্থালি ও হোম লিভিং','Home & Living','🛏️',4),
('shop','বিউটি ও ব্যক্তিগত যত্ন','Beauty & Personal Care','🧴',5),
('shop','মা ও শিশু','Mother & Baby','🍼',6),
('shop','খেলাধুলা ও ফিটনেস','Sports & Fitness','🏋️',7),
('shop','বই ও স্টেশনারি','Books & Stationery','📖',8),
('shop','জুয়েলারি ও অ্যাকসেসরিজ','Jewellery & Accessories','📿',9),
('shop','মোবাইল ও গ্যাজেট','Mobile & Gadgets','📱',10),
('shop','কম্পিউটার ও আইটি','Computer & IT','🖱️',11),
('shop','আসবাবপত্র','Furniture','🪑',12),
('shop','খেলনা ও গেমস','Toys & Games','🚗',13),
('shop','অটো ও মোটর সরঞ্জাম','Auto & Motor Accessories','🪖',14);

INSERT INTO items (name_bn,name_en,unit,unit_en,photo,category_id,gov_min,gov_max,gov_varieties,gov_date,probable_price,sort) VALUES
('আটা','Flour','কেজি','kg','images/cat-essentials.jpg',9,59.5,NULL,NULL,'2026-12-17',65.45,0),
('আদা','Ginger','কেজি','kg','images/cb-ada.jpg',7,164.0,176.5,2,'2026-11-22',178.2,1),
('আলু','Potato','কেজি','kg','images/kd-alu.jpg',4,NULL,NULL,NULL,NULL,NULL,2),
('উস্তা','','কেজি','kg','images/cb-usta.jpg',4,NULL,NULL,NULL,NULL,71.5,3),
('কই','','কেজি','kg','images/cb-koi.jpg',3,NULL,NULL,NULL,NULL,258.5,4),
('কদু','','পিস','pc','images/cb-stock-kodu.jpg',4,NULL,NULL,NULL,NULL,66.0,5),
('করলা','Bitter Gourd','কেজি','kg','images/cat-vegetables.jpg',4,NULL,NULL,NULL,NULL,NULL,6),
('কলা','Banana','হালি','4 pcs','images/cat-essentials.jpg',5,NULL,NULL,NULL,NULL,NULL,7),
('খাসির মাংস','Mutton','কেজি','kg','images/cat-fish.jpg',3,1000.0,NULL,NULL,'2026-12-17',1100.0,8),
('গরুর মাংস','Beef','কেজি','kg','images/cat-fish.jpg',3,739.5,NULL,NULL,'2026-12-17',813.45,9),
('চা পাতা','Tea Leaves','কেজি','kg','images/cat-essentials.jpg',9,NULL,NULL,NULL,NULL,NULL,10),
('চাল','Rice','কেজি','kg','images/kd-chal.jpg',1,48.0,73.5,6,'2026-12-17',61.6,11),
('চিনি','Sugar','কেজি','kg','images/cat-essentials.jpg',9,133.5,NULL,NULL,'2026-12-17',146.85,12),
('ছোট ইলিশ','','কেজি','kg','images/cb-chhoto-ilish.jpg',3,NULL,NULL,NULL,NULL,935.0,13),
('জয়েন্ট কলা','','হালি','4 pcs','images/cb-joint-kola.jpg',5,NULL,NULL,NULL,NULL,30.25,14),
('টমেটো','Tomato','কেজি','kg','images/kd-tomato.jpg',4,NULL,NULL,NULL,NULL,NULL,15),
('ডাল (মসুর)','Lentil (Masur)','কেজি','kg','images/kd-dal.jpg',2,125.0,NULL,NULL,'2026-12-17',137.5,16),
('ডিম','Egg','খাঁচি','crate','images/kd-dim.jpg',6,NULL,NULL,NULL,NULL,330.0,17),
('ড্রাগন ফল','Dragon Fruit','কেজি','kg','images/cat-essentials.jpg',5,NULL,NULL,NULL,NULL,NULL,18),
('ঢেঁড়স','Okra','কেজি','kg','images/cat-vegetables.jpg',4,NULL,NULL,NULL,NULL,NULL,19),
('তেল (সয়াবিন)','Soybean Oil','লিটার','L','images/kd-tel.jpg',8,164.0,NULL,NULL,'2026-12-17',180.4,20),
('দুধ','Milk','লিটার','L','images/cat-essentials.jpg',9,NULL,NULL,NULL,NULL,NULL,21),
('ধনিয়া পাতা','','১০০ গ্রাম আটি','100 g bunch','images/cb-stock-dhoniar-pata.jpg',4,NULL,NULL,NULL,NULL,16.5,22),
('নতুন আলু','','কেজি','kg','images/cb-stock-notun-alu.jpg',4,NULL,NULL,NULL,NULL,38.5,23),
('পটল','','কেজি','kg','images/kd-potol.jpg',4,NULL,NULL,NULL,NULL,44.0,24),
('পাতাকপি','','কেজি','kg','images/cb-patakopi.jpg',4,NULL,NULL,NULL,NULL,30.25,25),
('পুরনো আলু','','কেজি','kg','images/cb-stock-purono-alu.jpg',4,NULL,NULL,NULL,NULL,27.5,26),
('পেঁয়াজ','Onion','কেজি','kg','images/kd-peyaj.jpg',7,62.0,62.0,2,'2026-11-22',72.6,27),
('পেয়ারা','Guava','কেজি','kg','images/cat-essentials.jpg',5,NULL,NULL,NULL,NULL,NULL,28),
('ফুলকপি','Cauliflower','কেজি','kg','images/cb-fulkopi.jpg',4,NULL,NULL,NULL,NULL,30.25,29),
('বাঁধাকপি','Cabbage','পিস','pc','images/cat-vegetables.jpg',4,NULL,NULL,NULL,NULL,NULL,30),
('বেগুন','Brinjal','কেজি','kg','images/cb-begun.jpg',4,NULL,NULL,NULL,NULL,NULL,31),
('ব্রয়লার মুরগি','','কেজি','kg','images/cb-stock-broiler-murgi.jpg',3,NULL,NULL,NULL,NULL,NULL,32),
('মরিচ (কাঁচা)','','কেজি','kg','images/cb-morich.jpg',7,227.5,NULL,NULL,'2026-11-22',NULL,33),
('মরিচ (শুকনা)','Dried Chilli','কেজি','kg','images/cat-spices.jpg',7,NULL,NULL,NULL,NULL,NULL,34),
('মাছ (রুই)','Fish (Rui)','কেজি','kg','images/cat-fish.jpg',3,NULL,NULL,NULL,NULL,NULL,35),
('মিষ্টি কুমড়া','Pumpkin','কেজি','kg','images/cat-vegetables.jpg',4,NULL,NULL,NULL,NULL,NULL,36),
('মুরগি','Chicken','কেজি','kg','images/cat-fish.jpg',3,NULL,NULL,NULL,NULL,NULL,37),
('মুলা','','কেজি','kg','images/cb-mula.jpg',4,NULL,NULL,NULL,NULL,NULL,38),
('রসুন','Garlic','কেজি','kg','images/cb-roshun.jpg',7,179.5,198.0,2,'2026-11-22',NULL,39),
('লবণ','Salt','কেজি','kg','images/cat-essentials.jpg',9,NULL,NULL,NULL,NULL,NULL,40),
('লাউ','Bottle Gourd','পিস','pc','images/cat-vegetables.jpg',4,NULL,NULL,NULL,NULL,NULL,41),
('শসা','Cucumber','কেজি','kg','images/cb-shosha.jpg',4,NULL,NULL,NULL,NULL,NULL,42),
('সাবান','Soap','পিস','pc','images/cat-essentials.jpg',9,NULL,NULL,NULL,NULL,NULL,43),
('সিম','','কেজি','kg','images/cb-sim.jpg',4,NULL,NULL,NULL,NULL,NULL,44),
('সিলভার কার্প','','কেজি','kg','images/cb-stock-silver-carp.jpg',3,NULL,NULL,NULL,NULL,NULL,45),
('হলুদ','Turmeric','কেজি','kg','images/cat-spices.jpg',7,NULL,NULL,NULL,NULL,NULL,46),
('আটা (প্যাকেটজাত)','','কেজি','kg','images/cat-essentials.jpg',9,59.5,NULL,NULL,'2026-12-17',NULL,47),
('আমন চাল - মাঝারি','','কেজি','kg','images/cat-rice.jpg',1,58.0,NULL,NULL,'2026-12-17',NULL,48),
('আমন চাল - মোটা','','কেজি','kg','images/cat-rice.jpg',1,49.0,NULL,NULL,'2026-12-17',NULL,49),
('আমন চাল - সরু','','কেজি','kg','images/cat-rice.jpg',1,73.5,NULL,NULL,'2026-12-17',NULL,50),
('আয়োডিনযুক্ত লবণ (প্যাকেটজাত)','','কেজি','kg','images/cat-essentials.jpg',9,36.0,NULL,NULL,'2026-12-17',NULL,51),
('খামারের মুরগি','','কেজি','kg','images/cat-essentials.jpg',3,164.5,NULL,NULL,'2026-12-17',NULL,52),
('চিনি (দেশী)','','কেজি','kg','images/cat-essentials.jpg',9,133.5,NULL,NULL,'2026-12-17',NULL,53),
('ছোলা - গোটা','','কেজি','kg','images/cat-essentials.jpg',2,87.5,NULL,NULL,'2026-12-17',NULL,54),
('ডিম ফার্ম - লাল','','৪টি','4 pcs','images/cat-fish.jpg',6,47.5,NULL,NULL,'2026-12-17',NULL,55),
('বোরো চাল - মাঝারি','','কেজি','kg','images/cat-rice.jpg',1,56.0,NULL,NULL,'2026-12-17',NULL,56),
('বোরো চাল - মোটা','','কেজি','kg','images/cat-rice.jpg',1,48.0,NULL,NULL,'2026-12-17',NULL,57),
('বোরো চাল - সরু','','কেজি','kg','images/cat-rice.jpg',1,68.0,NULL,NULL,'2026-12-17',NULL,58),
('মুগ ডাল','','কেজি','kg','images/cat-rice.jpg',2,125.0,NULL,NULL,'2026-12-17',NULL,59),
('সয়াবিন তেল','','লিটার','L','images/cat-spices.jpg',8,164.0,NULL,NULL,'2026-12-17',NULL,60);

INSERT INTO price_reports (item_id,item_name,market_id,user_id,price_min,price_max,photo,status,reported_on) VALUES
(2,'আদা',2,NULL,160.0,NULL,'images/cb-ada.jpg','verified','2026-11-22'),
(4,'উস্তা',2,NULL,60.0,70.0,'images/cb-usta.jpg','verified','2026-11-22'),
(5,'কই',2,NULL,220.0,250.0,'images/cb-koi.jpg','verified','2026-11-22'),
(6,'কদু',2,NULL,60.0,NULL,'images/cb-stock-kodu.jpg','verified','2026-11-22'),
(14,'ছোট ইলিশ',2,NULL,800.0,900.0,'images/cb-chhoto-ilish.jpg','verified','2026-11-22'),
(15,'জয়েন্ট কলা',2,NULL,25.0,30.0,'images/cb-joint-kola.jpg','verified','2026-11-22'),
(18,'ডিম',2,NULL,300.0,NULL,'images/kd-dim.jpg','verified','2026-11-22'),
(23,'ধনিয়া পাতা',2,NULL,15.0,NULL,'images/cb-stock-dhoniar-pata.jpg','verified','2026-11-22'),
(24,'নতুন আলু',2,NULL,35.0,NULL,'images/cb-stock-notun-alu.jpg','verified','2026-11-22'),
(25,'পটল',2,NULL,40.0,NULL,'images/kd-potol.jpg','verified','2026-11-22'),
(26,'পাতাকপি',2,NULL,28.0,NULL,'images/cb-patakopi.jpg','verified','2026-11-22'),
(27,'পুরনো আলু',2,NULL,25.0,NULL,'images/cb-stock-purono-alu.jpg','verified','2026-11-22'),
(28,'পেঁয়াজ',2,NULL,70.0,NULL,'images/kd-peyaj.jpg','verified','2026-11-22'),
(30,'ফুলকপি',2,NULL,28.0,NULL,'images/cb-fulkopi.jpg','verified','2026-11-22'),
(32,'বেগুন',2,NULL,63.0,NULL,'images/cb-begun.jpg','verified','2026-11-22'),
(33,'ব্রয়লার মুরগি',2,NULL,185.0,NULL,'images/cb-stock-broiler-murgi.jpg','verified','2026-11-22'),
(34,'মরিচ (কাঁচা)',2,NULL,28.0,NULL,'images/cb-morich.jpg','verified','2026-11-22'),
(39,'মুলা',2,NULL,23.0,NULL,'images/cb-mula.jpg','verified','2026-11-22'),
(40,'রসুন',2,NULL,80.0,NULL,'images/cb-roshun.jpg','verified','2026-11-22'),
(43,'শসা',2,NULL,35.0,NULL,'images/cb-shosha.jpg','verified','2026-11-22'),
(45,'সিম',2,NULL,60.0,NULL,'images/cb-sim.jpg','verified','2026-11-22'),
(46,'সিলভার কার্প',2,NULL,260.0,NULL,'images/cb-stock-silver-carp.jpg','verified','2026-11-22');

INSERT INTO products (shop_id,category_id,name_bn,name_en,unit,unit_en,price,photo,icon,is_demo,demo_shop,featured,status,sort) VALUES
(NULL,10,'পুরুষদের কটন টি-শার্ট','Men''s Cotton T-Shirt','টি','pc',450,'https://img-va.myshopline.com/image/store/1750952623510/variantimage62022-New-Cotton-Men-s-T-Shirt-Short-sleeve-T-shirt-Men-Solid-Color-O-Neck.jpg?h=800&q=80&w=800','👕',1,'ডেমো পোশাক / গার্মেন্টস',1,'approved',0),
(NULL,10,'ফরমাল শার্ট','Formal Shirt','টি','pc',850,'https://rukminim1.flixcart.com/image/714/857/jlzhci80/shirt/g/m/e/40-ares0892black-arrow-original-imaf9y5czxnhkgkd.jpeg','👔',1,'ডেমো পোশাক / গার্মেন্টস',1,'approved',100),
(NULL,10,'ডেনিম জিন্স প্যান্ট','Denim Jeans Pant','টি','pc',1250,'https://oceans.tokyo.jp/choice/wp-content/uploads/2023/10/61hCeMlh-JL._AC_UL1200.webp','👖',1,'ডেমো পোশাক / গার্মেন্টস',0,'approved',200),
(NULL,10,'মহিলাদের থ্রি-পিস','Women''s Three-Piece Set','সেট','set',1850,'https://peachmode.com/cdn/shop/files/1778664447803-workbench-1778664447803.jpg?v=1778666305','🥻',1,'ডেমো পোশাক / গার্মেন্টস',0,'approved',300),
(NULL,10,'শীতের জ্যাকেট','Winter Jacket','টি','pc',1650,'https://img-va.myshopline.com/image/store/2002692397/1677547158393/fd53ea30333644ea3190e54dad5ca1a9-1.jpg?w=1000&h=1000','🧥',1,'ডেমো পোশাক / গার্মেন্টস',0,'approved',400),
(NULL,11,'সিলিং ফ্যান','Ceiling Fan','টি','pc',3450,'https://img.myshopline.com/image/store/1705544490393/3-188.png?w=2880&h=1920','🌀',1,'ডেমো হোম অ্যাপ্লায়েন্স',1,'approved',1),
(NULL,11,'ইলেকট্রিক কেটলি','Electric Kettle','টি','pc',1150,'https://yunpan.cdn.site.joinf.com/5272920314511747/4sHrCzhi6i.jpeg?imageMogr2/format/webp/auto-orient','🫖',1,'ডেমো হোম অ্যাপ্লায়েন্স',1,'approved',101),
(NULL,11,'ব্লেন্ডার মেশিন','Blender Machine','টি','pc',2850,'https://images.jdmagicbox.com/quickquotes/images_main/bar-single-blender-size-180-x-180-x-420-mm-2224003937-c85scmn2.jpg','🥤',1,'ডেমো হোম অ্যাপ্লায়েন্স',0,'approved',201),
(NULL,11,'রাইস কুকার','Rice Cooker','টি','pc',2250,'https://reviewstreets.com/wp-content/uploads/2026/08/rice-cookers-reviews-hero.png','🍚',1,'ডেমো হোম অ্যাপ্লায়েন্স',0,'approved',301),
(NULL,11,'টেবিল ফ্যান','Table Fan','টি','pc',1950,'https://wonderlamp.shop/189617-modal/table-fan-carthage-rotary-3-speed-40w-fabrilamp.jpg','🌬️',1,'ডেমো হোম অ্যাপ্লায়েন্স',0,'approved',401),
(NULL,12,'LED টিভি ৩২ ইঞ্চি','LED TV 32 inch','টি','pc',18500,'https://pub-7348febb2f2346e08a55d343deacb501.r2.dev/product-images/6e34c360-516d-4489-937d-0cd3d5423080/d08b2212-e6e7-439e-9416-83792b4f3ddf/1787689124905-0.jpeg','📺',1,'ডেমো ইলেকট্রনিক্স',1,'approved',2),
(NULL,12,'ওয়্যারলেস হেডফোন','Wireless Headphone','টি','pc',1450,'https://m.media-amazon.com/images/I/6181wRqDwUL.jpg','🎧',1,'ডেমো ইলেকট্রনিক্স',1,'approved',102),
(NULL,12,'ব্লুটুথ স্পিকার','Bluetooth Speaker','টি','pc',1850,'https://easymedia.online/uploads/products/14986591252555-Bluetooth-Speaker-18.jpg','🔊',1,'ডেমো ইলেকট্রনিক্স',0,'approved',202),
(NULL,12,'পাওয়ার ব্যাংক ১০,০০০mAh','Power Bank 10,000mAh','টি','pc',1250,'https://it.wxjinli123.com/uploads/p/643a67f9061c47a2a71e305d7be1bc79.webp','🔋',1,'ডেমো ইলেকট্রনিক্স',0,'approved',302),
(NULL,12,'স্মার্ট ওয়াচ','Smart Watch','টি','pc',2450,'https://m.media-amazon.com/images/I/71c5pUkTNqL.jpg_BO30,255,255,255_UF750,750_SR1910,1000,0,C_QL100_.jpg','⌚',1,'ডেমো ইলেকট্রনিক্স',0,'approved',402),
(NULL,13,'পুরুষদের স্নিকার্স','Men''s Sneakers','জোড়া','pair',1450,'https://images.nexusapp.co/assets/02/84/06/364851519.jpg','👟',1,'ডেমো জুতা ও ফুটওয়্যার',1,'approved',3),
(NULL,13,'লেদার স্যান্ডেল','Leather Sandal','জোড়া','pair',850,'https://allformetoday.com/cdn/shop/files/S4eb2638731cc479cb9abb4f569ba3190a.webp?v=1725255987&width=720','🩴',1,'ডেমো জুতা ও ফুটওয়্যার',1,'approved',103),
(NULL,13,'মহিলাদের হিল জুতা','Women''s Heel Shoes','জোড়া','pair',1250,'https://cdn.ownerclan.com/DKMEurN5T99vtqdp62SgVEunqBfeVJiY_qKVJoalHBg/marketize/auto/as/v1.jpg','👠',1,'ডেমো জুতা ও ফুটওয়্যার',0,'approved',203),
(NULL,13,'বাচ্চাদের স্কুল জুতা','Children''s School Shoes','জোড়া','pair',750,'https://p.globalsources.com/IMAGES/PDT/B6058106766/School-shoes.jpg','👞',1,'ডেমো জুতা ও ফুটওয়্যার',0,'approved',303),
(NULL,13,'রানিং জুতা','Running Shoes','জোড়া','pair',1850,'https://marathonhandbook.com/wp-content/uploads/Daily-Shoe-Ranking-Puma-Velocity-Nitro-4.jpg','🏃',1,'ডেমো জুতা ও ফুটওয়্যার',0,'approved',403),
(NULL,14,'ডাবল বেডশিট সেট','Double Bedsheet Set','সেট','set',1050,'https://m.media-amazon.com/images/I/91Cz9XodmQL.jpg','🛏️',1,'ডেমো গৃহস্থালি ও হোম লিভিং',1,'approved',4),
(NULL,14,'পর্দা','Curtain','জোড়া','pair',850,'https://cdn.shopify.com/s/files/1/0726/7182/2131/files/plain_curtain.png?v=1748495367','🪟',1,'ডেমো গৃহস্থালি ও হোম লিভিং',1,'approved',104),
(NULL,14,'কুশন কভার সেট','Cushion Cover Set','সেট','set',450,'https://i.pinimg.com/originals/5a/58/6b/5a586b1e2da9f3befd4388c416cdae59.jpg','🛋️',1,'ডেমো গৃহস্থালি ও হোম লিভিং',0,'approved',204),
(NULL,14,'বেতের ঝুড়ি','Cane Basket','টি','pc',350,'https://m.media-amazon.com/images/I/61JfWWJCSeL.jpg','🧺',1,'ডেমো গৃহস্থালি ও হোম লিভিং',0,'approved',304),
(NULL,14,'LED টেবিল ল্যাম্প','LED Table Lamp','টি','pc',650,'https://assets.wfcdn.com/im/13185457/resize-h600-w600%5Ecompr-r85/3553/355301568/Adjustable+Cordless+Led+Tabel+Lamp+With+Dimmable+Light+%26+Rgb+Colours.jpg','💡',1,'ডেমো গৃহস্থালি ও হোম লিভিং',0,'approved',404),
(NULL,15,'ফেসওয়াশ','Face Wash','টি','pc',250,'https://curocin.com/wp-content/uploads/2025/10/Face-Wash-1-1024x1024.webp','🧴',1,'ডেমো বিউটি ও ব্যক্তিগত যত্ন',1,'approved',5),
(NULL,15,'ময়েশ্চারাইজার ক্রিম','Moisturizer Cream','টি','pc',450,'https://images.rawpixel.com/image_social_landscape/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIzLTA5L3Jhd3BpeGVsb2ZmaWNlNF9jb250YWluZXJfb2ZfbW9pc3R1cmlzZXJfc2ltcGxlX21pbmltYWxfcHJlc2VudF8xMjExYzRhNi0yMmE4LTQ4NTUtOTMxOS1lMTRiMDg3NDQ3ODJfMS5qcGc.jpg','🫧',1,'ডেমো বিউটি ও ব্যক্তিগত যত্ন',1,'approved',105),
(NULL,15,'লিপস্টিক','Lipstick','টি','pc',350,'https://idiva-media.ilnmedia.com/content/2025/Jan/3_6777c5e8d7efe.jpg?w=1500&h=1125&cc=1','💄',1,'ডেমো বিউটি ও ব্যক্তিগত যত্ন',0,'approved',205),
(NULL,15,'হেয়ার অয়েল','Hair Oil','টি','pc',220,'https://fahimabeauty.com/cdn/shop/files/Botttle-Mockup_1.jpg?v=1716865421&width=1946','🫙',1,'ডেমো বিউটি ও ব্যক্তিগত যত্ন',0,'approved',305),
(NULL,15,'সানস্ক্রিন SPF50','Sunscreen SPF50','টি','pc',550,'https://aurabeautybar.com/cdn/shop/products/CL10456_i1_B_9208deb4-af99-4a51-b0a8-2ae580fd678a_jpg.jpg?v=1679882349&width=533','☀️',1,'ডেমো বিউটি ও ব্যক্তিগত যত্ন',0,'approved',405),
(NULL,16,'বেবি ডায়াপার (৪০ পিস)','Baby Diaper, 40 pcs','প্যাকেট','packet',850,'https://cdn.cdnparenting.com/articles/2019/06/19140807/Baby-Diapers.jpg','🍼',1,'ডেমো মা ও শিশু',1,'approved',6),
(NULL,16,'বেবি লোশন','Baby Lotion','টি','pc',320,'https://images.apollo247.in/pub/media/catalog/product/J/O/JOH0100_1-AUG23_1.jpg?tr=q-60,f-webp,w-1900,dpr-1,c-at_max','🧴',1,'ডেমো মা ও শিশু',1,'approved',106),
(NULL,16,'শিশুদের খেলনা সেট','Children''s Toy Set','সেট','set',650,'https://www.ecommercefulfilment.com/wp-content/uploads/2025/12/toys-games.jpg','🧸',1,'ডেমো মা ও শিশু',0,'approved',206),
(NULL,16,'বেবি ওয়াইপস','Baby Wipes','প্যাকেট','packet',180,'https://stock4u-data.s3.ap-southeast-2.amazonaws.com/wp-content/uploads/2022/03/27202935/D04-1536x1536.jpg','🧻',1,'ডেমো মা ও শিশু',0,'approved',306),
(NULL,16,'শিশুদের পোশাক সেট','Children''s Clothing Set','সেট','set',550,'https://img.tori.net/dynamic/960w/item/45442137/dd3b7c67-5d00-4554-9d83-7f718e395d39','👶',1,'ডেমো মা ও শিশু',0,'approved',406),
(NULL,17,'ডাম্বেল সেট ৫ কেজি','Dumbbell Set 5 kg','সেট','set',1450,'https://firstplacemm.com/cdn/shop/files/Pair_5Kg.jpg?v=1739678081&width=1346','🏋️',1,'ডেমো খেলাধুলা ও ফিটনেস',1,'approved',7),
(NULL,17,'যোগা ম্যাট','Yoga Mat','টি','pc',850,'https://www.lovemymat.com/cdn/shop/articles/Unrolling_yoga_mat.png?v=1749858615','🧘',1,'ডেমো খেলাধুলা ও ফিটনেস',1,'approved',107),
(NULL,17,'ক্রিকেট ব্যাট','Cricket Bat','টি','pc',1850,'https://cricmod.com/wp-content/uploads/2023/02/cricket-bat-1024x536-optimized.webp','🏏',1,'ডেমো খেলাধুলা ও ফিটনেস',0,'approved',207),
(NULL,17,'ফুটবল','Football','টি','pc',950,'https://static.vecteezy.com/system/resources/thumbnails/072/595/131/small/a-soccer-ball-sits-on-the-grass-in-front-of-trees-photo.jpg','⚽',1,'ডেমো খেলাধুলা ও ফিটনেস',0,'approved',307),
(NULL,17,'স্কিপিং রোপ','Skipping Rope','টি','pc',250,'https://www.besthealthmag.ca/wp-content/uploads/2022/07/skipping-rope-hero.jpg?resize=568,568','🪢',1,'ডেমো খেলাধুলা ও ফিটনেস',0,'approved',407),
(NULL,18,'উপন্যাস — বাংলা সাহিত্য','Novel — Bengali Literature','টি','pc',350,'https://matribhasa.com/wp-content/uploads/2026/10/mc_tagore_yogayog_bn_front-300x450.webp','📖',1,'ডেমো বই ও স্টেশনারি',1,'approved',8),
(NULL,18,'ইংরেজি গ্রামার বই','English Grammar Book','টি','pc',450,'https://www.kaoersi.com/upload/cms/20230906/ab1b17d93dd9e7d2cce4426ad864fb99.png','📘',1,'ডেমো বই ও স্টেশনারি',1,'approved',108),
(NULL,18,'নোটবুক (৬টির প্যাক)','Notebook, pack of 6','প্যাকেট','packet',300,'https://kenresearch.s3.ap-south-1.amazonaws.com/products/blog_images/Notebook.jpg','📓',1,'ডেমো বই ও স্টেশনারি',0,'approved',208),
(NULL,18,'কলম সেট (১০টি)','Pen Set, 10 pcs','প্যাকেট','packet',200,'https://m.media-amazon.com/images/I/91sQJHbf+nL.jpg','🖊️',1,'ডেমো বই ও স্টেশনারি',0,'approved',308),
(NULL,18,'স্কুল ব্যাগ','School Bag','টি','pc',950,'https://img.myloview.com/murals/backpack-700-77911753.jpg','🎒',1,'ডেমো বই ও স্টেশনারি',0,'approved',408),
(NULL,19,'ইমিটেশন নেকলেস সেট','Imitation Necklace Set','সেট','set',850,'https://mir-s3-cdn-cf.behance.net/projects/max_808_webp/7bf76e137143967.Y3JvcCw5OTksNzgyLDAsMjQ5.jpeg','📿',1,'ডেমো জুয়েলারি ও অ্যাকসেসরিজ',1,'approved',9),
(NULL,19,'কানের দুল','Earrings','জোড়া','pair',450,'https://d25xd2afqp2r8a.cloudfront.net/blog/35bb3686-bc42-49c9-89cd-9a9946c12991.JPG','💎',1,'ডেমো জুয়েলারি ও অ্যাকসেসরিজ',1,'approved',109),
(NULL,19,'আংটি','Ring','টি','pc',550,'https://www.kalyanjewellers.net/images/Jewellery/Rings/images/AADRIKA-GOLD-RING.jpg','💍',1,'ডেমো জুয়েলারি ও অ্যাকসেসরিজ',0,'approved',209),
(NULL,19,'চুড়ি সেট (১২টি)','Bangle Set, 12 pcs','সেট','set',400,'https://m.media-amazon.com/images/I/719AG7t9psL.jpg','💫',1,'ডেমো জুয়েলারি ও অ্যাকসেসরিজ',0,'approved',309),
(NULL,19,'নোজ পিন','Nose Pin','টি','pc',250,'https://i.pinimg.com/originals/b8/c1/9a/b8c19a440e15605a5eb3eeb64db77795.jpg','✨',1,'ডেমো জুয়েলারি ও অ্যাকসেসরিজ',0,'approved',409),
(NULL,20,'স্মার্টফোন (ডেমো মডেল)','Smartphone, demo model','টি','pc',14500,'https://t.ctcdn.com.br/yaSbby0NtECKxYUmBCgQ18lsKNY=/5760x3240/smart/i481579.jpeg','📱',1,'ডেমো মোবাইল ও গ্যাজেট',1,'approved',10),
(NULL,20,'মোবাইল কভার','Mobile Cover','টি','pc',350,'https://rukminim2.flixcart.com/image/612/612/xif0q/shopsy-cases-covers/m/3/g/hot8puff-back-cover-mbcase-original-imah27qjvkyfces8.jpeg?q=70','📲',1,'ডেমো মোবাইল ও গ্যাজেট',1,'approved',110),
(NULL,20,'ফাস্ট চার্জার','Fast Charger','টি','pc',650,'https://i.ebayimg.com/images/g/kLAAAOSwWa9m5AD4/s-l1600.jpg','🔌',1,'ডেমো মোবাইল ও গ্যাজেট',0,'approved',210),
(NULL,20,'ওয়্যারলেস ইয়ারবাডস','Wireless Earbuds','টি','pc',1250,'https://m.media-amazon.com/images/I/71bAaOwndlL.jpg_BO30,255,255,255_UF750,750_SR1910,1000,0,C_QL100_.jpg','🎧',1,'ডেমো মোবাইল ও গ্যাজেট',0,'approved',310),
(NULL,20,'সেলফি স্টিক','Selfie Stick','টি','pc',450,'https://www.iphonelife.com/sites/iphonelife.com/files/styles/full_width_wide_2x/public/selfiestick_0.jpg','🤳',1,'ডেমো মোবাইল ও গ্যাজেট',0,'approved',410),
(NULL,21,'ওয়্যারলেস মাউস','Wireless Mouse','টি','pc',650,'https://m.media-amazon.com/images/I/61h1LeowYgL.jpg','🖱️',1,'ডেমো কম্পিউটার ও আইটি',1,'approved',11),
(NULL,21,'মেকানিক্যাল কিবোর্ড','Mechanical Keyboard','টি','pc',2450,'','⌨️',1,'ডেমো কম্পিউটার ও আইটি',1,'approved',111),
(NULL,21,'ল্যাপটপ ব্যাগ','Laptop Bag','টি','pc',1250,'https://canyon.eu/blog/wp-content/uploads/2026/05/laptop_bag.jpg','💼',1,'ডেমো কম্পিউটার ও আইটি',0,'approved',211),
(NULL,21,'USB পেনড্রাইভ ৬৪GB','USB Pen Drive 64GB','টি','pc',850,'https://image.doba.com/dg5-uRqkweUcjQVh/usb-30-flash-drive-64-gb-pendrive-64gb-usb3-0-usb-stick-pen-drive-64gb-flash-usb-disk-key-ring.jpg','💾',1,'ডেমো কম্পিউটার ও আইটি',0,'approved',311),
(NULL,21,'মনিটর স্ট্যান্ড','Monitor Stand','টি','pc',950,'https://www.thedecentliving.com/wp-content/uploads/2020/05/monitor-stand-800.jpg','🖥️',1,'ডেমো কম্পিউটার ও আইটি',0,'approved',411),
(NULL,22,'কাঠের চেয়ার','Wooden Chair','টি','pc',2450,'https://images.pexels.com/photos/11112728/pexels-photo-11112728.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940','🪑',1,'ডেমো আসবাবপত্র',1,'approved',12),
(NULL,22,'সোফা সেট','Sofa Set','সেট','set',24500,'https://media.designcafe.com/wp-content/uploads/2020/09/23161523/sofa-set-designs-for-small-living-room.jpg','🛋️',1,'ডেমো আসবাবপত্র',1,'approved',112),
(NULL,22,'বুকশেলফ','Bookshelf','টি','pc',6500,'https://thebookwars.ca/wp-content/uploads/2023/07/A-book-shelf-.jpg','🗄️',1,'ডেমো আসবাবপত্র',0,'approved',212),
(NULL,22,'ওয়ারডরোব','Wardrobe','টি','pc',18500,'https://images.squarespace-cdn.com/content/v1/579202971b631b5dbc741986/1519754164947-358HR18KUL8PIN7OMCGS/wardrobe.jpeg?format=2500w','🚪',1,'ডেমো আসবাবপত্র',0,'approved',312),
(NULL,22,'টি-টেবিল','Tea Table','টি','pc',3250,'https://css.lakiq.com/site/img/item/2024/12/08/15277439/600x600.jpg','☕',1,'ডেমো আসবাবপত্র',0,'approved',412),
(NULL,23,'রিমোট কন্ট্রোল গাড়ি','Remote Control Car','টি','pc',1450,'https://chasevalue.pk/cdn/shop/files/1._babfec71-6be4-4895-9b9d-30f73a67301f.jpg?v=1779743008','🚗',1,'ডেমো খেলনা ও গেমস',1,'approved',13),
(NULL,23,'পাজল সেট','Puzzle Set','সেট','set',450,'','🧩',1,'ডেমো খেলনা ও গেমস',1,'approved',113),
(NULL,23,'টেডি বিয়ার','Teddy Bear','টি','pc',650,'https://res.halfphoto.com/o/1776459972705878/cute_beige_teddy_bear.jpg','🧸',1,'ডেমো খেলনা ও গেমস',0,'approved',213),
(NULL,23,'বিল্ডিং ব্লক সেট','Building Block Set','সেট','set',850,'https://m.media-amazon.com/images/I/81eSqMH1XXL.jpg','🧱',1,'ডেমো খেলনা ও গেমস',0,'approved',313),
(NULL,23,'পানির পিস্তল','Water Gun','টি','pc',250,'https://cdn.zeptonow.com/production/tr:w-403,ar-1200-1200,pr-true,f-auto,q-40,dpr-2/cms/product_variant/afb3738c-6f0b-4d9e-9373-59fa1afd9e1c.jpg','🔫',1,'ডেমো খেলনা ও গেমস',0,'approved',413),
(NULL,24,'মোটরসাইকেল হেলমেট','Motorcycle Helmet','টি','pc',1850,'https://www.cyclegear.com/_a/product_images/2584/3354/bell_moto9_s_flex_hello_cousteau_stripes_helmet_gloss_white_red_480x480.jpg','🪖',1,'ডেমো অটো ও মোটর সরঞ্জাম',1,'approved',14),
(NULL,24,'বাইক গ্লাভস','Bike Gloves','জোড়া','pair',450,'https://cdn.hiconsumption.com/wp-content/uploads/2024/05/REVIT-Cayenne-2-Motorcycle-Gloves-F-5-24-4.jpg','🧤',1,'ডেমো অটো ও মোটর সরঞ্জাম',1,'approved',114),
(NULL,24,'গাড়ির মোবাইল হোল্ডার','Car Mobile Holder','টি','pc',350,'https://my.fareastmfg.com/upload/8311/image/20251027/dashboard-phone-holder--4--546897.webp','🚗',1,'ডেমো অটো ও মোটর সরঞ্জাম',0,'approved',214),
(NULL,24,'টায়ার পাম্প','Tyre Pump','টি','pc',850,'https://cdn11.bigcommerce.com/s-rktwx7erof/images/stencil/original/image-manager/bicycle-floor-pump-copy.jpg?t=1756713555','🛞',1,'ডেমো অটো ও মোটর সরঞ্জাম',0,'approved',314),
(NULL,24,'বাইক লক','Bike Lock','টি','pc',550,'https://assets-a.safe.co.uk/products/grande/153728.jpg','🔒',1,'ডেমো অটো ও মোটর সরঞ্জাম',0,'approved',414);

INSERT INTO food_items (restaurant_bn,restaurant_en,restaurant_line,name_bn,name_en,price,unit,unit_en,photo,is_demo,sort) VALUES
('উদাহরণ রেস্টুরেন্ট ১','Example Restaurant 1','Biryani & khichuri — demo menu','চিকেন বিরিয়ানি','Chicken Biryani',180,'প্লেট','plate','https://palatepalace.com/recipe-images/chicken-biryani.jpg',1,0),
('উদাহরণ রেস্টুরেন্ট ১','Example Restaurant 1','Biryani & khichuri — demo menu','বিফ খিচুড়ি','Beef Khichuri',150,'প্লেট','plate','https://sagarathome.com/cdn/shop/files/BR10_AachariBeefKhichuri_B_1000x.png?v=1707546896',1,1),
('উদাহরণ রেস্টুরেন্ট ২','Example Restaurant 2','Rice & fish sets — demo menu','ভাত ও ইলিশ মাছ','Rice & Hilsa Fish',220,'সেট','set','https://upload.wikimedia.org/wikipedia/commons/thumb/4/4d/Ilish_Bhaat.jpg/330px-Ilish_Bhaat.jpg',1,2),
('উদাহরণ রেস্টুরেন্ট ২','Example Restaurant 2','Rice & fish sets — demo menu','ভাত ও কই মাছ ভাজি','Rice & Fried Koi Fish',160,'সেট','set','https://img-verda.wongnai.com/p/1920x0/2025/07/24/f68d7754e1ed43508d50e14efb052a07.jpg',1,3),
('উদাহরণ রেস্টুরেন্ট ৩','Example Restaurant 3','Simple sets — demo menu','ডিম-ভাত সেট','Egg-Rice Set',90,'সেট','set','https://www.eatingonadime.com/wp-content/uploads/2024/07/RedoEggFriedRiceLR-12.jpg',1,4),
('উদাহরণ রেস্টুরেন্ট ৩','Example Restaurant 3','Simple sets — demo menu','পরোটা ও মিশ্র সবজি','Paratha & Mixed Vegetables',70,'সেট','set','https://b.zmtcdn.com/data/dish_photos/372/24a72844b8a70878306628b0b0360372.jpeg',1,5);

INSERT INTO secondhand (user_id,title,title_en,details,price,market_id,photos_json,is_demo,status) VALUES
(NULL,'ব্যবহৃত সাইকেল','Used bicycle','',3500,NULL,'["https://ourcommunitybikes.org/wp-content/uploads/2024/05/IMG_2723-scaled.jpg"]',1,'live'),
(NULL,'পুরনো মোবাইল ফোন','Old mobile phone','',5200,NULL,'["https://www.fetro.dev/images/nostalgic-phone.jpg"]',1,'live'),
(NULL,'ব্যবহৃত চেয়ার ও টেবিল','Used chair & table','',1800,NULL,'["https://media.karousell.com/media/photos/products/2024/5/3/set_meja_makan_4_kerusi_usedse_1714745460_2f7e8dec_progressive.jpg"]',1,'live'),
(NULL,'পুরনো বই — গল্প ও পাঠ্যবই','Old books — stories & textbooks','',600,NULL,'["https://sr-website.shiprocket.in/wp-content/uploads/2022/09/Books.jpg"]',1,'live');

INSERT INTO jobs (user_id,title_bn,title_en,meta_bn,meta_en,description,salary,positions,is_demo,status) VALUES
(NULL,'সেলসম্যান দরকার','Salesman wanted','মুদি দোকান · ভেড়ামারা বাজার · ১ জন','Grocery shop · Bheramara Bazar · 1 person','','',1,1,'live'),
(NULL,'দোকান সহকারী দরকার','Shop assistant wanted','কাপড়ের দোকান · ভেড়ামারা · ২ জন','Clothing shop · Bheramara · 2 persons','','',1,1,'live');

INSERT INTO coupons (code,name_bn,name_en,terms_bn,terms_en,value,min_spend,valid_until,coming_soon,active,sort) VALUES
('COUPON-1','বাজার কুপন','Bazar Coupon','যেকোনো অর্ডারে ৳১ ছাড়','Applies to any order',1,0,'2026-12-27',0,1,0),
('SOON-delivery-free','ডেলিভারি ফ্রি কুপন','Free Delivery Coupon','প্রোফাইলের ৩টি ধাপ পূরণ করলে সক্রিয় হবে','Activates after completing 3 profile steps',0,0,NULL,1,1,1),
('COUPON-2','সরাসরি পণ্যের কুপন','Direct Product Coupon','সরাসরি পণ্যের অর্ডারে ৳২ ছাড়','Applies to direct product orders',2,0,'2026-12-27',0,1,2),
('COUPON-3','প্রথম অর্ডার কুপন','First Order Coupon','প্রথম অর্ডারে ৳৩ ছাড়','Applies to the first order',3,0,'2026-12-27',0,1,3),
('COUPON-4','মাছ-মাংস কুপন','Fish & Meat Coupon','মাছ-মাংসের অর্ডারে ৳২ ছাড়','Applies to fish & meat orders',2,0,'2026-12-27',0,1,4),
('COUPON-5','বড় বাজার কুপন','Big Bazar Coupon','যেকোনো অর্ডারে ৳১ ছাড়','Applies to any order',1,0,'2026-12-27',0,1,5);

INSERT INTO delivery_tiers (min_spend,discount) VALUES
(99,45),
(299,90),
(499,120),
(999,135);

INSERT INTO parcel_rates (dest_bn,dest_en,batch_bn,batch_en,express_bn,express_en,instant_bn,instant_en,batch_fee,express_fee,instant_fee,sort) VALUES
('মিরপুর','Mirpur','৳২০–৩৫ (জোন অনুযায়ী)','৳20–35 (by zone)','৳২৫–৭৫ (জোন অনুযায়ী)','৳25–75 (by zone)','৳৩০–৯০ (জোন অনুযায়ী)','৳30–90 (by zone)',35,75,90,0),
('পোড়াদহ','Poradah','৳৪০','৳40','৳৬০','৳60','৳১১০','৳110',40,60,110,1),
('রূপপুর','Ruppur','৳৫০','৳50','৳৫৫','৳55','৳১১০','৳110',50,55,110,2),
('কুষ্টিয়া সদর','Kushtia Sadar','৳৫০','৳50','৳৬০','৳60','৳১২০','৳120',50,60,120,3),
('কুষ্টিয়া','Kushtia','৳৫০','৳50','৳৬০','৳60','৳১২০','৳120',50,60,120,4),
('ঈশ্বরদী','Ishwardi','৳৫০','৳50','৳৬০','৳60','৳১৩০','৳130',50,60,130,5),
('দৌলতপুর','Daulatpur','৳৫০','৳50','৳৬০','৳60','৳১২০','৳120',50,60,120,6),
('লালপুর','Lalpur','৳৬০','৳60','৳৯০','৳90','৳১৮০','৳180',60,90,180,7);

INSERT INTO medicines (name_bn,name_en,sort) VALUES
('প্যারাসিটামল (Napa)','Paracetamol (Napa)',0),
('অ্যামোক্সিসিলিন','Amoxicillin',1),
('সিট্রিজিন','Cetirizine',2),
('ওমিপ্রাজল (Losectil)','Omeprazole (Losectil)',3),
('মেট্রোনিডাজল','Metronidazole',4),
('আয়রন ট্যাবলেট','Iron tablet',5),
('ভিটামিন সি','Vitamin C',6),
('স্যালাইন (ORS)','Saline (ORS)',7),
('কাশির সিরাপ','Cough syrup',8),
('ব্যান্ডেজ ও তুলা','Bandage & cotton',9);

INSERT INTO faqs (category,q_bn,q_en,a_bn,a_en,sort) VALUES
('other','দাম কোথা থেকে আসে?','Where do the prices come from?','দাম আসে শুধু ব্যবহারকারীদের রিপোর্ট ও সরকারি (DAM) তথ্য থেকে। বিজ্ঞাপন থাকলে তাতে “বিজ্ঞাপন” লেখা থাকবে।','Prices come only from users'' reports and government (DAM) data. Any ad is marked “Ad”.',0),
('delivery','কিনে দিন (Buy For Me) কী?','What is Buy For Me?','পণ্য আর দোকানের নাম বলুন — পার্টনার সেই দোকান থেকে কিনে পৌঁছে দেবেন। আপনি আগাম কোম্পানিকে পেমেন্ট করবেন; পার্টনার নিজের টাকায় কিনবেন, আর ডেলিভারির পর ১ ঘণ্টার মধ্যে টাকা ফেরত পাবেন।','Tell us the product and the shop name — a partner buys it from that shop and delivers it to you. You pay the company in advance; the partner buys with their own money and is reimbursed within 1 hour of delivery.',1),
('order','দরদাম করা যায়?','Can I bargain on a price?','হ্যাঁ — একটা পণ্যে সর্বোচ্চ ৩ রাউন্ড দরদাম করা যায়।','Yes — you can bargain on a product, up to 3 rounds.',2),
('order','ফেরতের নিয়ম কী?','What is the return rule?','প্যাকেটজাত / শুকনো পণ্য: ডেলিভারির ৭ দিনের মধ্যে। তাজা / পচনশীল পণ্য: ডেলিভারির দিনেই জানাতে হবে। ভুল, নষ্ট বা না-পাওয়া পণ্য: যেকোনো সময় জানানো যাবে। দোকানের ভুলে ফেরতের ডেলিভারি চার্জ দোকান দেবে; মন বদলে আপনি দেবেন। ফেরতের টাকা দোকান সরাসরি আপনাকে দেবে — bKash / Rocket / Upay-এ, লেনদেন নম্বরসহ। প্ল্যাটফর্ম কখনো আপনার টাকা হাতে রাখে না।','Packaged / dry goods: within 7 days of delivery. Fresh / perishable goods: on the same day as delivery. Wrong, damaged or missing product: you can report any time. If the shop was at fault, the shop pays the return delivery charge; if you changed your mind, you pay it. The refund comes directly from the shop (bKash / Rocket / Upay, with the transaction number). The platform never holds your money.',3),
('payment','পেমেন্ট কীভাবে করবো?','How do I pay?','COD-এ দিতে পারেন, অথবা bKash / Rocket / Upay-এ পেমেন্ট করে লেনদেন নম্বর দেবেন।','Pay by COD, or pay with bKash / Rocket / Upay and enter the transaction number.',4),
('order','অর্ডারের অবস্থা কোথায় দেখবো?','Where do I see my order''s status?','ডেলিভারি ট্যাবে আপনার নিজের অর্ডারের তালিকা আছে — একটা অর্ডারে চাপ দিলে তার অবস্থা আর পার্টনারের লাইভ অবস্থান দেখা যাবে।','On the Delivery tab you will find your own orders — tap an order to see its status and the partner''s live position.',5),
('pin','PIN ভুলে গেলে কী করবো?','I forgot my PIN — what do I do?','অস্থায়ী PIN চান — আপনার ইমেইল থাকলে সেখানে যাবে, না থাকলে অ্যাডমিন ফোনে জানিয়ে দেবেন। অস্থায়ী PIN ৩০ মিনিটের জন্য বৈধ — সেটা দিয়ে ঢুকে সাথে সাথে নতুন PIN বসাবেন।','Ask for a temporary PIN — if you have an email it goes there, otherwise the admin tells you by phone. The temporary PIN works for 30 minutes — log in with it and set a new PIN right away.',6),
('other','মার্চেন্ট অ্যাকাউন্ট কীভাবে খুলবো?','How do I open a merchant account?','প্রথমবার অ্যাপ খুলে মার্চেন্ট বেছে নিন, অথবা অ্যাকাউন্ট থেকে “মার্চেন্ট অ্যাকাউন্ট তৈরি করুন” চাপুন। অ্যাডমিন যাচাই করে আপনার মার্চেন্ট ID চালু করবেন।','When you first open the app, choose Merchant — or from your Account, tap “Create a merchant account”. The admin verifies your application and activates your merchant ID.',7);

INSERT INTO pages (slug,title_bn,title_en,sub_bn,sub_en,body_bn,body_en) VALUES
('protection','ক্রেতা সুরক্ষা','Buyer Protection','BAZAR360-তে কেনা মানেই আপনি একা নন। নিচের নিয়মগুলো লিখিত — দোকান, পার্টনার আর অ্যাডমিন সবাই এগুলো মেনে চলে। কোনো সমস্যা হলে অর্ডার পেজ থেকে "সমস্যা আছে" চাপুন — অভিযোগটি অ্যাডমিন ও সংশ্লিষ্ট দোকান দুজনেই দেখবে।','Buying on BAZAR360 means you are not alone. The rules below are written down — the shop, partner and admin all follow them. If there is a problem, tap "Report a problem" on the order page — both the admin and the shop concerned will see the complaint.','<section class="card"><h2>ফেরতের সময়সীমা</h2><ul><li><strong>প্যাকেটজাত / শুকনো পণ্য (চাল, ডাল, তেল, মসলা, নিত্যপ্রয়োজনীয়):</strong> ডেলিভারির <strong>৭ দিনের</strong> মধ্যে ফেরত চাওয়া যাবে।</li><li><strong>তাজা / পচনশীল পণ্য (সবজি, মাছ, মাংস, ফল, দুধ):</strong> শুধু <strong>একই দিনে</strong> — ডেলিভারির দিনেই জানাতে হবে।</li><li><strong>ভুল পণ্য, নষ্ট/ভাঙা পণ্য, বা পণ্য না পাওয়া:</strong> সময়সীমার বাইরেও জানানো যাবে — এগুলো দোকানের ভুল, আপনার নয়।</li></ul></section><section class="card"><h2>ফেরত ডেলিভারির চার্জ কে দেবে?</h2><ul><li><strong>ভুল / নষ্ট / না-পাওয়া পণ্য:</strong> ফেরত ডেলিভারির চার্জ <strong>দোকান</strong> দেবে — আপনার কোনো খরচ নেই।</li><li><strong>মন বদলেছে (পণ্য ঠিক আছে, তবু ফেরত চান):</strong> ফেরত ডেলিভারির চার্জ <strong>আপনি</strong> দেবেন।</li><li>পাইলটে ফেরতের ডেলিভারি হয় পার্টনার দিয়ে, অথবা দোকানে সরাসরি — যেটা সুবিধা, সেটা অভিযোগে লেখা থাকবে।</li></ul></section><section class="card"><h2>টাকা ফেরত কীভাবে হবে?</h2><ul><li>ফেরতের টাকা <strong>দোকান</strong> দেবে — bKash / Rocket / Upay-এ, লেনদেন নম্বরসহ। অভিযোগে লেনদেন নম্বর লেখা থাকবে।</li><li><strong>প্ল্যাটফর্ম কখনো আপনার টাকা হাতে রাখে না।</strong> অগ্রিম টাকা কোম্পানির নয় — এটাই আমাদের প্রথম নিয়ম। তাই ফেরতের টাকা দোকানের কাছ থেকেই আসে, আমাদের হিসাব দিয়ে যায় না।</li><li>COD অর্ডারে পণ্য ফেরত দিলে ক্যাশ ফেরতের বিষয়টি দোকান ও আপনার মধ্যে সরাসরি মেটে; অ্যাডমিন শুধু দেখে যে মিটেছে কি না।</li></ul></section><section class="card"><h2>সমস্যা জানালে কী হয়?</h2><ol><li>অর্ডার পেজে "সমস্যা আছে" চাপুন — কী হয়েছে, লিখুন (ছবি থাকলে চ্যাটে পাঠান)।</li><li>অভিযোগটি অ্যাডমিনের কাছে যায়; সংশ্লিষ্ট দোকানও দেখতে পায়।</li><li>অ্যাডমিন ২ দিনের মধ্যে জবাব দেয় — ফেরত, বদল, নাকি টাকা ফেরত, সিদ্ধান্ত জানানো হয়।</li><li>সিদ্ধান্ত মানা না হলে অ্যাডমিন দোকানটির বিরুদ্ধে ব্যবস্থা নেয় (সতর্কবার্তা থেকে তালিকা থেকে সরানো পর্যন্ত)।</li></ol></section><section class="card"><h2>যা এই সুরক্ষায় পড়ে না</h2><ul><li>আপনি নিজে ভুল করে অর্ডার করেছেন, আর পণ্য ঠিকঠাক পৌঁছেছে — তখন ফেরত শুধু দোকানের সদয় সিদ্ধান্তে।</li><li>তাজা পণ্য একদিন পার হয়ে গেলে — সেটা আর ফেরতযোগ্য নয়।</li><li>দোকানের বাইরে (রাস্তায়/অন্য জায়গায়) কেনা পণ্য — এখানকার নিয়ম শুধু BAZAR360 দিয়ে কেনা পণ্যের জন্য।</li></ul><p class="muted">এই নিয়মগুলো পাইলটের নিয়ম — তাওফিক (প্রতিষ্ঠাতা) চাইলে পরে বদলাতে পারবেন; বদলালে এখানেই লেখা থাকবে।</p></section><p><a href="orders">আমার অর্ডার — সমস্যা জানান</a> • <a href="delivery-rules">ডেলিভারি নিয়ম</a></p>','<section class="card"><h2>Return time limits</h2><ul><li><strong>Packaged / dry goods (rice, lentils, oil, spices, daily essentials):</strong> You can ask for a return within <strong>7 days</strong> of delivery.</li><li><strong>Fresh / perishable goods (vegetables, fish, meat, fruit, milk):</strong> Only <strong>the same day</strong> — you must report it on the day of delivery.</li><li><strong>Wrong item, damaged/broken item, or item not received:</strong> You can report these even after the time limit — they are the shop''s fault, not yours.</li></ul></section><section class="card"><h2>Who pays the return delivery charge?</h2><ul><li><strong>Wrong / damaged / not-received item:</strong> The return delivery charge is paid by the <strong>shop</strong> — no cost to you.</li><li><strong>Changed your mind (the item is fine, but you still want to return it):</strong> The return delivery charge <strong>you</strong> pay.</li><li>In the pilot, the return is delivered by a partner, or directly to the shop — whichever is easier will be written in the complaint.</li></ul></section><section class="card"><h2>How will the money be refunded?</h2><ul><li>The refund is paid to you directly by the <strong>shop</strong> — by bKash / Rocket / Upay, with the transaction number. The transaction number will be written in the complaint.</li><li><strong>The platform never holds your money.</strong> Advance money is not the company''s — that is our first rule. So the refund comes from the shop, never through our accounts.</li><li>For a COD order return, the cash refund is settled directly between you and the shop; the admin only checks that it was settled.</li></ul></section><section class="card"><h2>What happens when you report a problem?</h2><ol><li>Tap "Report a problem" on the order page — write what happened (send a photo in chat if you have one).</li><li>The complaint goes to the admin; the shop concerned can see it too.</li><li>The admin replies within 2 days — return, replacement, or refund, the decision is told to you.</li><li>If the decision is not followed, the admin takes action against the shop (from a warning up to removal from the list).</li></ol></section><section class="card"><h2>What this protection does not cover</h2><ul><li>You ordered the wrong thing yourself and the item arrived fine — then a return is only at the shop''s goodwill.</li><li>Fresh goods after a day has passed — they are no longer returnable.</li><li>Goods bought outside a shop (on the street / elsewhere) — these rules cover only goods bought through BAZAR360.</li></ul><p class="muted">These are the pilot''s rules — Taufiq (the founder) can change them later if he wants; any change will be written here.</p></section><p><a href="orders">My Orders — Report a Problem</a> • <a href="delivery-rules">Delivery Rules</a></p>'),
('delivery-rules','ডেলিভারি নিয়ম','Delivery Rules','ডেলিভারি কীভাবে হয়, কোথায় আটকালে কী হবে — সব লিখিত। এই নিয়মগুলো গ্রাহক, দোকান ও পার্টনার — তিন পক্ষের জন্যই এক।','How delivery works and what happens if it gets stuck — all in writing. These rules are the same for all three sides: customer, shop and partner.','<section class="card"><h2>প্রতিটি ধাপে অবস্থা জানানো হবে (L1)</h2><p>পার্সেল কোথায় আছে, তা সবসময় জানা যাবে। প্রতিটি হস্তান্তরে (দোকান থেকে পার্টনার, এক পার্টনার থেকে আরেক পার্টনার) পার্টনার অবস্থা আপডেট করবেন:</p><ol><li>অর্ডার হয়েছে</li><li>পার্টনার নিশ্চিত করেছেন</li><li>দাম জানানো হয়েছে</li><li>পেমেন্টের অপেক্ষায় / পেমেন্ট হয়েছে</li><li>কেনা হচ্ছে</li><li>ডেলিভারি চলছে</li><li>ডেলিভারি হয়েছে</li></ol><p class="muted">অর্ডার পেজের "অবস্থার ধাপ" ও ট্র্যাক পেজে এই ধাপগুলো দেখা যায় — অনুমানের ধাপ নয়, আসল ঘটনা থেকে লেখা।</p></section><section class="card"><h2>ডেলিভারির চেষ্টা — সর্বোচ্চ ৩ বার (L2)</h2><ul><li>পার্টনার সর্বোচ্চ <strong>৩ বার</strong> ডেলিভারির চেষ্টা করবেন। প্রতিবার চেষ্টার কারণ লেখা থাকবে (যেমন: ফোন ধরেননি, ঠিকানা ভুল)।</li><li>৩ বার চেষ্টার পরও না পৌঁছালে পার্সেল <strong>ফেরত</strong> যাবে — দোকানে (মার্কেটপ্লেস অর্ডার) অথবা অর্ডার বাতিল হবে (কিনে দিন অর্ডার)।</li><li><strong>ফেরতের চার্জ:</strong> গ্রাহকের ভুলে (ফোন না ধরা, ভুল ঠিকানা) ফেরত হলে ফেরত ডেলিভারির চার্জ গ্রাহক দেবে; দোকান বা পার্টনারের ভুলে হলে দোকান দেবে।</li><li>bKash/Rocket/Upay-এ আগে পেমেন্ট করা থাকলে ফেরতের টাকা দোকান সরাসরি লেনদেন নম্বরসহ ফেরত দেবে — প্ল্যাটফর্ম টাকা হাতে রাখে না।</li></ul></section><section class="card"><h2>ওজন ও ভারী পণ্য (L3)</h2><ul><li>"কিনে দিন" অর্ডারে পণ্যের <strong>ওজন (কেজি)</strong> লিখুন — পার্টনার ওজন দেখে ডেলিভারির পরিকল্পনা করেন।</li><li><strong>৫ কেজি পর্যন্ত</strong> সাধারণ ডেলিভারি ফি প্রযোজ্য (সাধারণ ৳৬০ / এক্সপ্রেস ৳১১০ / প্রিমিয়াম ৳১৮০)।</li><li><strong>৫ কেজির বেশি</strong> হলে পার্টনার দাম জানানোর সময় অতিরিক্ত চার্জ (যদি লাগে) জানাবেন — আপনি পেমেন্ট করার আগেই জানবেন, পরে নয়।</li><li><strong>ভঙ্গুর পণ্য</strong> (কাঁচের জিনিস, ডিম, ফল) অর্ডারে চিহ্নিত করুন — পিকআপের সময় পার্টনার ছবি তুলে প্যাকেজিং যাচাই করেন।</li></ul></section><section class="card"><h2>সংগ্রহ পয়েন্ট থেকে নেওয়া (L22)</h2><p>বাড়িতে ডেলিভারির বদলে আপনি চাইলে <strong>সংগ্রহ পয়েন্ট</strong> (Collection Partner-এর দোকান) থেকে নিজে সংগ্রহ করতে পারেন — এটা সস্তা। শুধু <strong>আগে পেমেন্ট করা</strong> (bKash/Rocket/Upay + লেনদেন নম্বর) অর্ডারে সংগ্রহ করা যায়; COD-তে সংগ্রহ হয় না। সংগ্রহের সময় OTP দেখাতে হবে।</p></section><section class="card"><h2>দেরি হলে কী হবে?</h2><ul><li>ডেলিভারি স্লট (সকাল / দুপুর / বিকেল) একটা <strong>সময়-জানালা</strong>, গ্যারান্টি নয় — রাস্তা, আবহাওয়া বা হাটের ভিড়ে দেরি হতে পারে।</li><li>দেরি হলে পার্টনার চ্যাটে জানাবেন; অ্যাডমিনও দেখতে পায় কোন অর্ডার ২ ঘণ্টার বেশি দেরি করছে।</li><li>গতির চাপে পার্টনারকে ঝুঁকি নিতে বলা হয় না — নিরাপত্তা আগে।</li></ul></section><p><a href="protection">ক্রেতা সুরক্ষা</a> • <a href="orders">আমার অর্ডার</a></p>','<section class="card"><h2>Status at every step (L1)</h2><p>You will always know where the parcel is. At every handover (shop to partner, one partner to another), the partner updates the status:</p><ol><li>Order placed</li><li>Partner confirmed</li><li>Price quoted</li><li>Waiting for payment / Paid</li><li>Buying now</li><li>Delivering</li><li>Delivered</li></ol><p class="muted">These steps show on the order page''s "status steps" and the track page — written from real events, not guesses.</p></section><section class="card"><h2>Delivery attempts — at most 3 times (L2)</h2><ul><li>The partner will try delivery at most <strong>3 times</strong> Each attempt''s reason will be written down (e.g. phone not answered, wrong address).</li><li>If it still cannot be delivered after 3 attempts, the parcel <strong>goes back</strong> — to the shop (marketplace order), or the order is cancelled (buy-for-me order).</li><li><strong>Return charge:</strong> If the return is the customer''s fault (phone not answered, wrong address), the customer pays the return delivery charge; if it is the shop''s or partner''s fault, the shop pays.</li><li>If you already paid by bKash/Rocket/Upay, the shop refunds the money directly with the transaction number — the platform never holds your money.</li></ul></section><section class="card"><h2>Weight and heavy items (L3)</h2><ul><li>In a "Buy For Me" order, write the item''s <strong>weight (kg)</strong> — the partner plans the delivery from the weight.</li><li><strong>Up to 5 kg</strong> the standard delivery fee applies (General ৳60 / Express ৳110 / Premium ৳180).</li><li><strong>More than 5 kg</strong> — the partner will tell you any extra charge when quoting the price, before you pay, not after.</li><li><strong>Fragile items</strong> (glass items, eggs, fruit) — mark them on the order; the partner takes a photo at pickup to check the packaging.</li></ul></section><section class="card"><h2>Pickup from a collection point (L22)</h2><p>Instead of home delivery, you can pick it up yourself from a <strong>collection point</strong> (a Collection Partner''s shop) — it is cheaper. Only <strong>prepaid</strong> (bKash/Rocket/Upay + transaction number) orders can be collected; COD orders cannot. You must show the OTP when collecting.</p></section><section class="card"><h2>What if it is late?</h2><ul><li>A delivery slot (morning / midday / afternoon) is a <strong>time window</strong>, not a guarantee — roads, weather or a crowded market can delay it.</li><li>If it is late, the partner will tell you in chat; the admin also sees which orders are more than 2 hours late.</li><li>A partner is never pushed to take risks for speed — safety comes first.</li></ul></section><p><a href="protection">Buyer Protection</a> • <a href="orders">My Orders</a></p>'),
('privacy','গোপনীয়তা নীতি','Privacy Policy','কল ও চ্যাট স্বয়ংক্রিয়ভাবে মনিটরিং করা হয়','Calls and chats are monitored automatically','<section class="card"><h2>১. রেকর্ডিং ও পর্যবেক্ষণ</h2><p>রেকর্ডিং ও পর্যবেক্ষণ: BAZAR360 এবং 360Van Express-এর ইন-অ্যাপ চ্যাট, অডিও কল ও ভিডিও কল রেকর্ড এবং সংরক্ষণ করা হয়। এই রেকর্ড ব্যবহার করা হয় সেবার স্বচ্ছতা বজায় রাখা, অভিযোগ যাচাই ও নিষ্পত্তি এবং সেবার মান উন্নত করার জন্য। রেকর্ড শুধুমাত্র কর্তৃপক্ষের পর্যবেক্ষণের কাজে ব্যবহৃত হয়।</p><h2>২. প্রচার</h2><p>প্রচার: সেবার প্রচার ও পরিচিতির উদ্দেশ্যে কিছু রেকর্ড ব্যবহার করা হতে পারে।</p></section>','<section class="card"><h2>1. Recording and monitoring</h2><p>Recording and monitoring: in-app chats, audio calls and video calls on BAZAR360 and 360Van Express are recorded and stored. These records are used to keep the service transparent, to verify and resolve complaints, and to improve service quality. Records are used only for monitoring by the authorities.</p><h2>2. Promotion</h2><p>Promotion: some records may be used to promote and publicise the service.</p></section>'),
('business-model','ব্যবসার মডেল','Business Model','BAZAR360 আর 360Van Express কীভাবে টাকা আয় করবে — যা ঠিক হয়েছে, যা ঠিক হয়নি, সব খোলাখুলি। এখানে কোনো বানানো সংখ্যা নেই।','How BAZAR360 and 360Van Express will earn money — what is decided and what is not, all out in the open. There is no made-up number here.','<div class="card"><h2>গ্রাহকের খরচ কীভাবে হয়</h2><p>প্রতিটি অর্ডারে খরচ তিনটি লাইনে ভাগ করা থাকে: পণ্যের দাম, ডেলিভারি চার্জ, আর গেটওয়ে চার্জ। পণ্যের দাম দোকান বা পার্টনার জানায়, ডেলিভারি চার্জ অর্ডারেই লেখা থাকে, আর গেটওয়ে চার্জ এখনো ঠিক হয়নি বলে সেখানে “শিগগিরই আসছে” দেখায়। প্রতিটি অর্ডারের চালানে এই হিসাব দেখা যায়।</p><p class="muted">আয়ের উৎস (ভবিষ্যতে): ডেলিভারি চার্জের ভাগ, প্রতি অর্ডারে কমিশন, গেটওয়ে চার্জ, Premium সাবস্ক্রিপশন, বিজ্ঞাপন। আজকের আয়: ৳০ — এখনো কোনোটাই চালু হয়নি।</p></div><div class="card"><h2>যা ঠিক হয়েছে</h2><ul><li>অ্যাসেট-লাইট পার্টনার মডেল — নিজস্ব হাব, গুদাম বা গাড়ি নেই; পার্টনার নিজের বাইকে ডেলিভারি দেয়।</li><li>Buy-for-me (কিনে দিন): গ্রাহক আগাম কোম্পানিকে টাকা দেয়, পার্টনার নিজের টাকায় কেনে; ডেলিভারির পর ১ ঘণ্টার মধ্যে টাকা ফেরত পায়।</li><li>পেমেন্ট: COD ও bKash/Rocket/Upay লেনদেন নম্বর চালু আছে।</li><li>দামাদামি: সর্বোচ্চ ৩ রাউন্ড, ৪৮ ঘণ্টা; দোকানের গোপন ফ্লোর দাম।</li><li>পয়েন্ট: OTP দিয়ে ডেলিভারি সম্পূর্ণ করলে ১০ পয়েন্ট, যাচাই করা দামের রিপোর্টে ৫ পয়েন্ট — পয়েন্টের এখনো টাকার মূল্য নেই।</li><li>পাইলট ভেড়ামারা; সারা বাংলাদেশের জেলা-উপজেলা-ইউনিয়ন-ওয়ার্ড কাঠামো তৈরি হচ্ছে।</li><li>কমিশন: পণ্যের দামের ৫% ফ্ল্যাট (প্রতি নিচের আলাদা হার এখনো ঠিক হয়নি)।</li><li>ডেলিভারি চার্জের ভাগ: পার্টনার পায় ৪০% (কাছে) / ৫৪% (দূরে)।</li><li>পেমেন্ট ফি ২% — দোকান বহন করে; গ্রাহকের বিলে যোগ হয় না।</li><li>দিনের বোনাস: প্রতি ডেলিভারিতে, কনসোল থেকে রোজ ঠিক হয়; মোট সর্বোচ্চ ৳১০০।</li></ul></div><div class="card"><h2>যা ঠিক হয়নি — সিদ্ধান্ত বাকি</h2><ul><li>ডেলিভারি চার্জের হার (সাধারণ / এক্সপ্রেস / প্রিমিয়াম স্তর অনুযায়ী)।</li><li>Premium / সাবস্ক্রিপশন আর বিজ্ঞাপন কবে চালু হবে।</li><li>SMS গেটওয়ে প্রোভাইডার ও কোম্পানির bKash/Nagad পেমেন্ট অ্যাকাউন্ট (নম্বর ও API চাবি)।</li></ul></div><p class="muted">লাইভ সংখ্যা (অর্ডার, পার্টনার, আয়) শুধু অ্যাডমিন দেখতে পারে। আপনি অ্যাডমিন হলে লগইন করুন।</p>','<div class="card"><h2>How a customer''s cost is made up</h2><p>Every order''s cost is split into three lines: the item price, the delivery charge, and the gateway charge. The shop or partner quotes the item price, the delivery charge is written on the order, and the gateway charge is not decided yet so it shows “coming soon”. This breakdown shows on every order''s receipt.</p><p class="muted">Income sources (in future): a share of the delivery charge, commission per order, gateway charge, Premium subscription, ads. Today''s income: ৳0 — none of these has started yet.</p></div><div class="card"><h2>What is decided</h2><ul><li>অ্যাসেট-লাইট পার্টনার মডেল — নিজস্ব হাব, গুদাম বা গাড়ি নেই; পার্টনার নিজের বাইকে ডেলিভারি দেয়।</li><li>Buy-for-me (কিনে দিন): গ্রাহক আগাম কোম্পানিকে টাকা দেয়, পার্টনার নিজের টাকায় কেনে; ডেলিভারির পর ১ ঘণ্টার মধ্যে টাকা ফেরত পায়।</li><li>পেমেন্ট: COD ও bKash/Rocket/Upay লেনদেন নম্বর চালু আছে।</li><li>দামাদামি: সর্বোচ্চ ৩ রাউন্ড, ৪৮ ঘণ্টা; দোকানের গোপন ফ্লোর দাম।</li><li>পয়েন্ট: OTP দিয়ে ডেলিভারি সম্পূর্ণ করলে ১০ পয়েন্ট, যাচাই করা দামের রিপোর্টে ৫ পয়েন্ট — পয়েন্টের এখনো টাকার মূল্য নেই।</li><li>পাইলট ভেড়ামারা; সারা বাংলাদেশের জেলা-উপজেলা-ইউনিয়ন-ওয়ার্ড কাঠামো তৈরি হচ্ছে।</li><li>কমিশন: পণ্যের দামের ৫% ফ্ল্যাট (প্রতি নিচের আলাদা হার এখনো ঠিক হয়নি)।</li><li>ডেলিভারি চার্জের ভাগ: পার্টনার পায় ৪০% (কাছে) / ৫৪% (দূরে)।</li><li>পেমেন্ট ফি ২% — দোকান বহন করে; গ্রাহকের বিলে যোগ হয় না।</li><li>দিনের বোনাস: প্রতি ডেলিভারিতে, কনসোল থেকে রোজ ঠিক হয়; মোট সর্বোচ্চ ৳১০০।</li></ul></div><div class="card"><h2>What is not decided — decision pending</h2><ul><li>ডেলিভারি চার্জের হার (সাধারণ / এক্সপ্রেস / প্রিমিয়াম স্তর অনুযায়ী)।</li><li>Premium / সাবস্ক্রিপশন আর বিজ্ঞাপন কবে চালু হবে।</li><li>SMS গেটওয়ে প্রোভাইডার ও কোম্পানির bKash/Nagad পেমেন্ট অ্যাকাউন্ট (নম্বর ও API চাবি)।</li></ul></div><p class="muted">Live numbers (orders, partners, income) are visible only to the admin. If you are the admin, sign in.</p>'),
('learn','শিখুন','Learn','বিক্রেতা আর পার্টনার — দুজনের জন্য ছোট ছোট গাইড। পড়ে নিন, তারপর কাজ শুরু করুন। কিছু না বুঝলে Observer-কে জিজ্ঞেস করুন।','Short guides for both sellers and partners. Read them, then start working. If anything is unclear, ask an Observer.','<section class="card"><h2>বিক্রেতার গাইড — ৫ মিনিটে শুরু</h2><h3>১. দোকান নিবন্ধন করুন</h3><p>বিক্রেতা প্যানেলে গিয়ে দোকানের নাম, বাজার, মোবাইল আর ঠিকানা দিন। নিবন্ধন ফ্রি — পাইলটে কোনো ফি নেই।</p><h3>২. পণ্য আর দাম যোগ করুন</h3><ul><li>পণ্যের নাম তালিকা থেকে বেছে নিন, নিজের দাম লিখুন।</li><li>স্টক সংখ্যা ঠিক রাখুন — স্টক শেষ হলে "স্টক নেই" দেখাবে, ভুল অর্ডার আসবে না।</li><li>পাইকারি দিতে চাইলে ধাপ-দাম বসান — যেমন ২–৯টি নিলে এক দাম, ১০–৯৯টি নিলে কম দাম, ১০০+ নিলে আরও কম। দাম আপনিই ঠিক করবেন।</li><li>ছবি তুলুন পরিষ্কার আলোতে — পণ্য যেন চেনা যায়।</li></ul><h3>৩. অফার দিন (ঐচ্ছিক)</h3><p>দিনশেষে ছাড় বা আজকের অফার বানান — ছাড় শুধু আপনার নিজের লাভ থেকে দেবেন, কেনা দামের নিচে নয়।</p><h3>৪. অর্ডার এলে কী করবেন</h3><ul><li>অর্ডার দেখে পণ্য তৈরি রাখুন — পার্টনার এসে নিয়ে যাবে।</li><li>পণ্য ভুল/নষ্ট হলে নিজে জানান — লুকালে অভিযোগ আসবে।</li><li>পেমেন্ট: COD হলে পার্টনার ক্যাশ নিয়ে আসবে; bKash/Rocket/Upay হলে লেনদেন নম্বর দেখে নিশ্চিত করবেন।</li></ul><h3>৫. হিসাব দেখুন</h3><p>বিক্রেতা প্যানেলের "হিসাব" ট্যাবে দেখবেন — মোট আয় কত, কত COD বাকি, কোন অর্ডারের টাকা এসেছে। হিসাব শুধু আপনার অর্ডার থেকেই বানানো — অন্য কারো তথ্য নেই।</p><h3>৬. অভিযোগ এলে</h3><p>গ্রাহক সমস্যা জানালে বিক্রেতা প্যানেলে দেখতে পাবেন। ভুলটা স্বীকার করে ফেরত/বদল দিন — ক্রেতা সুরক্ষার নিয়মে লেখা আছে কে কী দেবে। অ্যাডমিনই সিদ্ধান্ত দেয়, আপনি শুধু সাড়া দিন।</p></section>','<section class="card"><h2>Seller''s Guide — start in 5 minutes</h2><h3>1. Register your shop</h3><p>Go to the seller panel and give the shop name, market, mobile number and address. Registration is free — there is no fee in the pilot.</p><h3>2. Add products and prices</h3><ul><li>Pick the product name from the list and write your own price.</li><li>Keep the stock count correct — when stock runs out it will show "Out of stock" and no wrong orders will come.</li><li>If you want to offer wholesale, set tiered prices — e.g. one price for 2–9 pieces, a lower price for 10–99, even lower for 100+. You set the prices.</li><li>Take photos in clear light — so the product can be recognised.</li></ul><h3>3. Give offers (optional)</h3><p>Make an end-of-day discount or a today''s offer — give discounts only from your own profit, never below the buying price.</p><h3>4. When an order comes</h3><ul><li>Keep the items ready after seeing the order — the partner will come and collect them.</li><li>If an item is wrong or damaged, tell us yourself — hiding it brings complaints.</li><li>Payment: for COD the partner brings the cash; for bKash/Rocket/Upay, confirm by checking the transaction number.</li></ul><h3>5. See your accounts</h3><p>See it in the "Accounts" tab of the seller panel — total income, how much COD is pending, which orders'' money arrived. The accounts are built only from your orders — nobody else''s data is in them.</p><h3>6. If a complaint comes</h3><p>When a customer reports a problem you will see it in the seller panel. Admit the mistake and return or replace the item — the buyer protection rules say who pays what. The admin decides; you only need to respond.</p></section>'),
('learn-partner','পার্টনারের গাইড','Partner''s Guide','','','<section class="card"><h2>পার্টনারের গাইড — ৫ মিনিটে শুরু</h2><h3>১. আবেদন আর অনুমোদন</h3><p>360Van Express অ্যাপে আবেদন করুন (নাম, মোবাইল, এলাকা, ৪ ডিজিটের পিন)। অ্যাডমিন অনুমোদন দিলে CRM ID পাবেন — তারপর লগইন করে অর্ডার ধরতে পারবেন।</p><h3>২. অর্ডার ধরুন, দাম জানান</h3><ul><li>কাছের অর্ডার দেখে "নিশ্চিত করুন" চাপুন।</li><li>"কিনে দিন" অর্ডারে দোকানে গিয়ে আসল দাম দেখে <strong>দাম জানান</strong> চাপুন — গ্রাহক অগ্রিম পেমেন্ট করার পর নিজের টাকায় কিনবেন। <strong>ডেলিভারির পর ১ ঘণ্টার মধ্যে টাকা ফেরত পাবেন।</strong></li><li>দাম জানানোর আগে COD অর্ডারেও দাম জানাতে হবে — নইলে পিকআপ হবে না।</li></ul><h3>৩. পেমেন্ট নিশ্চিত করুন</h3><ul><li>bKash/Rocket/Upay: গ্রাহকের লেনদেন নম্বর মিলিয়ে "গ্রাহক পেমেন্ট করেছেন" চাপুন।</li><li>COD: ডেলিভারির পর ক্যাশ নিয়ে "ক্যাশ সংগ্রহ নিশ্চিত করুন" চাপুন — টাকাটা দোকানের, আপনার নয়।</li></ul><h3>৪. পিকআপ, যাত্রা, ডেলিভারি</h3><ul><li>পিকআপের সময় পণ্য মিলিয়ে দেখুন; ভঙ্গুর পণ্য হলে ছবি তুলুন।</li><li>প্রতিটি ধাপে অবস্থা আপডেট করুন — গ্রাহক দেখতে পায় পার্সেল কোথায়।</li><li>ডেলিভারির OTP আপনি নিজে ঠিক করে গ্রাহককে জানান, তারপর সেই OTP দিয়ে ডেলিভারি নিশ্চিত করুন।</li><li>গ্রাহক না পেলে সর্বোচ্চ ৩ বার চেষ্টা — প্রতিবার কারণ লিখুন।</li></ul><h3>৫. আয় আর হিসাব</h3><p>আপনার আয় ডেলিভারি ফি থেকে — পণ্যের দাম থেকে নয়। 360Van Express অ্যাপের "আয়" পাতায় দেখবেন কত পেলেন, কত COD বাকি। পেমেন্ট সাপ্তাহিক — অ্যাডমিন জানিয়ে দেবে।</p><h3>৬. মনে রাখবেন</h3><ul><li>আপনি পার্টনার, কর্মচারী নন — নিজের সময়ে কাজ করবেন; পড়াশোনা আগে।</li><li>গ্রাহকের ফোন নম্বর অন্য কাউকে দেবেন না।</li><li>সন্দেহজনক অর্ডার (যেমন প্রথমবারের বড় COD) দেখলে অ্যাডমিনকে জানান — ফ্ল্যাগ করা অর্ডারে তাড়াহুড়ো করবেন না।</li></ul></section>
','<section class="card"><h2>Partner''s Guide — start in 5 minutes</h2><h3>1. Apply and get approved</h3><p>Apply in the 360Van Express app (name, mobile, area, 4-digit PIN). Once the admin approves you, you get a CRM ID — then sign in and start taking orders.</p><h3>2. Take orders, quote prices</h3><ul><li>See a nearby order and tap "Confirm".</li><li>"কিনে দিন" অর্ডারে দোকানে গিয়ে আসল দাম দেখে <strong>দাম জানান</strong> চাপুন — গ্রাহক অগ্রিম পেমেন্ট করার পর নিজের টাকায় কিনবেন। <strong>ডেলিভারির পর ১ ঘণ্টার মধ্যে টাকা ফেরত পাবেন।</strong></li><li>For COD orders too, you must quote the price before pickup — otherwise there will be no pickup.</li></ul><h3>3. Confirm payment</h3><ul><li>bKash/Rocket/Upay: match the customer''s transaction number, then tap "Customer has paid".</li><li>COD: after delivery, collect the cash and tap "Confirm cash collected" — the money belongs to the shop, not you.</li></ul><h3>4. Pickup, journey, delivery</h3><ul><li>At pickup, check the items match; if anything is fragile, take a photo.</li><li>Update the status at every step — the customer can see where the parcel is.</li><li>Set the delivery OTP yourself, tell the customer, then confirm the delivery with that OTP.</li><li>If you cannot find the customer, try at most 3 times — write the reason each time.</li></ul><h3>5. Income and accounts</h3><p>Your income comes from the delivery fee — not from the item price. See how much you earned and how much COD is pending on the "Income" page of the 360Van Express app. Payment is weekly — the admin will tell you.</p><h3>6. Remember</h3><ul><li>You are a partner, not an employee — work in your own time; studies come first.</li><li>Never give a customer''s phone number to anyone else.</li><li>If you see a suspicious order (e.g. a big first-time COD), tell the admin — do not rush a flagged order.</li></ul></section>
');

INSERT INTO festival_lists (title_bn,title_en,desc_bn,desc_en,items_text,sort) VALUES
('ঈদের বাজার তালিকা','ঈদের বাজার তালিকা','ঈদের আগে যা যা লাগে — আগেভাগে কিনলে ভিড় আর বাড়তি দাম দুটোই কমে।','ঈদের আগে যা যা লাগে — আগেভাগে কিনলে ভিড় আর বাড়তি দাম দুটোই কমে।','সেমাই
চিনি ও গুড়
দুধ ও ঘি
মাংস (গরু/খাসি/মুরগি)
মসলা
পোলাওয়ের চাল
তেল
ফল
মিষ্টি
নতুন জামা-কাপড়',0),
('রমজান মাসের বাজার তালিকা','রমজান মাসের বাজার তালিকা','রোজার মাসে যা যা লাগে — কেনার আগে দাম যাচাই করে নিন, আর একসাথে বেশি কিনে নষ্ট করবেন না।','রোজার মাসে যা যা লাগে — কেনার আগে দাম যাচাই করে নিন, আর একসাথে বেশি কিনে নষ্ট করবেন না।','ছোলা ও ডাল
খেজুর
চিনি ও গুড়
বেসন
তেল
পেঁয়াজ ও রসুন
মসলা (হলুদ, মরিচ, ধনিয়া)
লেবু ও শসা
দুধ ও দই
ফল (কলা, আপেল, মাল্টা)',1);

INSERT INTO observer_tasks (title,details,market_id,points,status,due_date) VALUES
('কলেজ বাজারে আজকের সবজির দাম যাচাই','আলু, পটল, বেগুন, পেঁয়াজ — ছবি সহ দাম জানান।',2,5,'open',NULL);
