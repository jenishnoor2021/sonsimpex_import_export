@extends('layouts.front')

@section('content')

<!-- BANNER
        ================================================== -->
<section class="full-screen top-position1 p-0">
    <div class="slider-fade1 owl-carousel owl-theme w-100 min-vh-100">
        <div class="item bg-img cover-background left-overlay-secondary" data-overlay-dark="8" data-background="{{ asset('front_assets/img/banner/page_32.jpg') }}">
            <div class="container d-flex flex-column">
                <div class="row align-items-center min-vh-100">
                    <div class="col-md-11 col-lg-9 col-xl-8 col-xxl-7">
                        <div class="mt-5 mt-sm-0">
                            <h1 class="slider-heading ls-minus-2px display-1 font-weight-800 lh-1 mb-2-6 mb-lg-2-9 text-white animated fadeInUp">Driven by Integrity</h1>
                            <a href="{{URL::to('/contact')}}" class="butn-style3 animated fadeInUp"><span>Get Started</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="item bg-img cover-background left-overlay-secondary" data-overlay-dark="8" data-background="{{ asset('front_assets/img/banner/slider07.png') }}">
            <div class="container d-flex flex-column">
                <div class="row align-items-center min-vh-100">
                    <div class="col-md-11 col-lg-9 col-xl-8 col-xxl-7">
                        <div class="mt-5 mt-sm-0">
                            <h1 class="slider-heading ls-minus-2px display-1 font-weight-800 lh-1 mb-2-6 mb-lg-2-9 text-white animated fadeInUp">Delivered With Care</h1>
                            <a href="{{URL::to('/contact')}}" class="butn-style3 animated fadeInUp"><span>Get Started</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="item bg-img cover-background left-overlay-secondary" data-overlay-dark="8" data-background="{{ asset('front_assets/img/banner/Agro1.jpg') }}">
            <div class="container d-flex flex-column">
                <div class="row align-items-center min-vh-100">
                    <div class="col-md-11 col-lg-9 col-xl-8 col-xxl-7">
                        <div class="mt-5 mt-sm-0">
                            <h1 class="slider-heading ls-minus-2px display-1 font-weight-800 lh-1 mb-2-6 mb-lg-2-9 text-white animated fadeInUp">Defined by quality</h1>
                            <a href="{{URL::to('/contact')}}" class="butn-style3 animated fadeInUp"><span>Get Started</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT US 
        ================================================== -->
<section class="about-style02">
    <div class="container">
        <div class="row align-items-center mt-n1-9">
            <div class="col-xl-5 mt-1-9">
                <div class="section-title02 mb-1-9 wow fadeInUp" data-wow-delay="200ms">
                    <span>Hancchate Sons Impex</span>
                    <h2 class="ls-minus-2px display-5 font-weight-800 lh-1 mb-1-9">About Us</h2>
                </div>
                <p class="mb-4 wow fadeInUp" data-wow-delay="350ms">Hancchate Sons Import Export Company is a dynamic and customer-focused international trading company committed to connecting global markets through reliable and efficient trade solutions. Founded with a strong belief in quality, transparency, and integrity, we specialize in the import and export of a wide range of goods across key global regions.</p>
                <p class="mb-4 wow fadeInUp" data-wow-delay="350ms">With a focus on excellence, Hancchate Sons has built strong relationships with suppliers and buyers in countries across Asia, the Middle East, Africa, and Europe. Whether sourcing premium-quality products or managing complex logistics, we ensure each transaction meets the highest standards of professionalism and compliance.</p>
                <a href="{{URL::to('/contact')}}" class="butn-style1 wow fadeInUp" data-wow-delay="200ms">Learn More</a>
            </div>
            <div class="col-xl-7 mt-1-9">
                <div class="ps-xl-4">
                    <div class="row">
                        <div class="col-md-6 col-lg-7 text-center text-md-start wow fadeInUp" data-wow-delay="200ms">
                            <div class="about-circle">
                                <img src="{{ asset('front_assets/img/content/ABOUT023.jpg') }}" loading="lazy" alt="...">
                                <div class="about-text rotating d-none d-md-block">
                                    <svg viewbox="0 0 200 200">
                                        <path id="textPath" d="M 85,0 A 85,85 0 0 1 -85,0 A 85,85 0 0 1 85,0" transform="translate(100,100)" fill="none" stroke-width="0"></path>
                                        <g font-size="20.8px">
                                            <text text-anchor="start">
                                                <textpath class="coloring" xlink:href="#textPath" startoffset="0%">HANCCHATE SONS IMPEX - IMPORT & EXPORT</textpath>
                                            </text>
                                        </g>
                                    </svg>
                                    <div class="about-icon"><img src="{{ asset('front_assets/img/logos/logo.png') }}" loading="lazy" alt="..." class="w-60px"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-5 wow fadeInUp" data-wow-delay="350ms">
                            <div class="about-author">
                                <div class="author-img"><img src="{{ asset('front_assets/img/logos/logo.png') }}" loading="lazy" alt="..."></div>
                                <h5 class="text-white mb-0 font-weight-700">HANCCHATE SONS IMPEX</h5>
                                <!--<span class="text-white d-block mb-3">CEO &amp; Founder</span>-->
                                <p class="text-white display-28">Driven by Integrity. Defined by Quality. Delivered with Care.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR MISSION
        ================================================== -->
<section class="py-0 why-choose-style2">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-6 col-xl-6" style="background: #f5f5f5;">
                <div class="right-content">
                    <div class="section-title01 mb-1-6 mb-md-2-6 wow fadeInUp" data-wow-delay="200ms">
                        <h2 class="display-5 font-weight-800 mb-md-0">
                            <span>Our </span>
                            <span class="text-primary">Mission</span>
                        </h2>
                    </div>
                    <p class="wow fadeInUp">“To become a globally trusted partner in international trade by delivering quality products, fostering strong global partnerships, and enabling seamless cross-border commerce.“</p>
                </div>
            </div>
            <div class="col-lg-6 col-xl-6 d-none d-lg-block">
                <div class="bg-img cover-background h-100 overflow-visible">
                    <img src="{{ asset('front_assets/img/content/mission.jpg') }}" loading="lazy" alt="..." class="mb-4" style="width: 100%;height: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR VISSION
        ================================================== -->
<section class="py-0 why-choose-style2">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-6 col-xl-6 d-none d-lg-block">
                <div class="bg-img cover-background h-100 overflow-visible">
                    <img src="{{ asset('front_assets/img/content/vission.jpg') }}" loading="lazy" alt="..." class="mb-4" style="width: 100%;height: 100%;">
                </div>
            </div>
            <div class="col-lg-6 col-xl-6" style="background: #f5f5f5;">
                <div class="right-content">
                    <div class="section-title01 mb-1-6 mb-md-2-6 wow fadeInUp" data-wow-delay="200ms">
                        <h2 class="display-5 font-weight-800 mb-md-0">
                            <span>Our </span>
                            <span class="text-primary">Vision</span>
                        </h2>
                    </div>
                    <p class="wow fadeInUp">"Our mission is to bridge markets across the world by providing efficient, reliable, and ethical import-export solutions. We aim to support businesses in accessing high-quality goods globally, while ensuring compliance, innovation, and customer satisfaction at every step of the trade process."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US
        ================================================== -->
<section class="py-0 why-choose-style2">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-6 col-xl-6" style="background: #f5f5f5;">
                <div class="right-content">
                    <div class="section-title01 mb-1-6 mb-md-2-6 wow fadeInUp" data-wow-delay="200ms">
                        <h2 class="display-5 font-weight-800 mb-md-0">
                            <span>Why Choose </span>
                            <span class="text-primary">Hancchate Sons?</span>
                        </h2>
                    </div>
                    <ul class="list-unstyled list-style9 mb-2-1 mb-md-2-8 wow fadeInUp" data-wow-delay="500ms">
                        <li>Strong international network</li>
                        <li>Timely and reliable deliveries</li>
                        <li>Strict quality control</li>
                        <li>End-to-end logistics support</li>
                        <li>Transparent communication and ethical business practices</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-xl-6 d-none d-lg-block">
                <div class="bg-img cover-background h-100 overflow-visible">
                    <img src="{{ asset('front_assets/img/content/why001.png') }}" loading="lazy" alt="..." class="mb-4" style="width: 100%;height: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BLOG
        ================================================== -->
<section class="bg-light blog-section">
    <div class="container">
        <div class="mb-1-9 mb-md-5 text-center wow fadeInUp" data-wow-delay="200ms">
            <span class="text-primary display-30 pb-3 text-uppercase lh-1 font-weight-700 mb-1 d-block">All Products</span>
            <h2 class="ls-minus-2px display-5 font-weight-800 lh-1 mb-0">Our Products</h2>
        </div>
        <div class="row mt-n2-2">
            <div class="col-md-6 col-lg-4 mt-2-2 rice wow fadeInUp" data-wow-delay="200ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/Agro1.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2"> Agro Products</h3>
                        <div class="product_desc">
                            <p>Welcome to HANCCHATE SONS– Your Trusted Global Partner in Premium Agro Products:</p>
                            <p>At HANCCHATE SONS we specialize in the export of high-quality agro commodities, delivering the rich flavors and nutritional value of India's agricultural heritage to markets across the globe. With a commitment to purity, sustainability, and excellence, we offer a wide range of carefully sourced and processed products that meet international quality standards.</p>
                            <h3 class="h4 mb-0 mt-1 mb-2">Our Product Range Includes:</h3>
                            <ul>
                                <li><strong>Spices (Whole & Powdered):</strong> A vibrant selection of authentic Indian spices, both in whole and ground form – rich in aroma, flavor, and health benefits.</li>
                                <li><strong>Food Grains:</strong> Superior quality grains including rice, wheat, and maize, sourced from trusted farms and processed to preserve natural goodness.</li>
                                <li><strong>Sugar & Jaggery:</strong> Premium-grade white sugar and traditional jaggery (solid and powdered) – natural sweeteners with unmatched taste and purity.</li>
                                <li><strong>Pulses:</strong>A diverse variety of protein-rich pulses such as lentils, chickpeas, and beans, hygienically packed and ready for export.</li>
                                <li><strong>Dehydrated Fruits & Vegetables (Flakes & Powder):</strong>Nutrient-dense, shelf-stable dehydrated fruits and vegetables – perfect for food processing, culinary use, and health formulations.</li>
                            </ul>
                            <p>
                                With a robust supply chain, modern processing facilities, and a customer-centric approach, we ensure timely delivery, consistent quality, and complete transparency in every transaction.
                            </p>
                            <li><strong>Partner with us for reliable sourcing of premium agro products – harvested by nature, perfected by us.</strong></li>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 coffee wow fadeInUp" data-wow-delay="350ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/TextTile.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Fashion & Lifestyle</h3>
                        <div class="product_desc">
                            <p>At HANCCHATE SONS, we specialize in exporting premium Fashion & Lifestyle products, with a dedicated focus on <b>Leather Goods</b> and <b>Garments & Apparels</b>. With a commitment to quality, craftsmanship, and contemporary design, we deliver world-class products to global markets, catering to both retail and wholesale clients.</p>
                            <p>
                                Our <b>leather product range</b> includes finely crafted handbags, wallets, belts, footwear, and accessories — all made from ethically sourced, top-grade leather and designed to meet the demands of international fashion standards. We combine traditional techniques with modern innovation to ensure durability, style, and comfort.
                            </p>
                            <p>
                                In the <b>Garments & Apparels</b> segment, we offer a wide variety of fashion-forward clothing for men, women, and children. From everyday wear to high-street fashion collections, our apparel line is known for superior fabric quality, precision tailoring, and trend-aligned designs.
                            </p>
                            <p>
                                With a strong emphasis on customer satisfaction, timely delivery, and sustainable practices, HANCCHATE SONS has earned a reputation as a trusted partner in the global fashion export industry.
                            </p>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 textile wow fadeInUp" data-wow-delay="500ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/Beverages.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Beverages</h3>
                        <div class="product_desc">
                            <h4>Tea</h4>
                            <p>
                                We are a trusted export company dedicated to delivering the finest Indian beverages to global markets, specializing in premium-quality Tea and Coffe.
                            </p>
                            <h4>Tea Exports</h4>
                            <p>
                                We offer a curated selection of *premium Indian teas, sourced from renowned plantations in **Assam, Darjeeling, and the Nilgiris*. Our tea range is known for its rich aroma, distinct flavor profiles, and consistent quality. Our product offerings include:
                            </p>
                            <ul>
                                <li><strong>CTC Tea:</strong>Strong, full-bodied tea ideal for milk-based preparations.</li>
                                <li><strong>Orthodox Tea:</strong>Hand-processed teas with delicate flavor, perfect for connoisseurs.</li>
                                <li><strong>Green Tea:</strong>Fresh, health-boosting teas rich in antioxidants.</li>
                            </ul>
                            <h4>Coffee</h4>
                            <p>
                                We supply <b>high-grade Indian Robusta and Arabica coffee beans</b> grown in the lush coffee estates of <b>Karnataka and Kerala</b>. Known for their bold flavor and aroma, our coffees are available in various forms to suit global demand:
                            </p>
                            <ul>
                                <li><strong>Green Coffee Beans:</strong> Unroasted beans for custom roasting.</li>
                                <li><strong>Roasted Coffee Beans:</strong>Freshly roasted beans ready for grinding or direct use.</li>
                                <li><strong>Ground Coffee:</strong>Finely ground for immediate brewing.</li>
                                <li><strong>Instant Coffee Powder:</strong>Convenient and quick to prepare, without compromising taste.</li>
                            </ul>
                            <p>
                                With a commitment to quality, sustainability, and timely delivery, we aim to be a reliable partner for importers seeking authentic Indian tea and coffee experiences.
                            </p>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 cumin wow fadeInUp" data-wow-delay="200ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/ProcessedFood.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Processed Food</h3>
                        <div class="product_desc">
                            <P>HANCCHATE SONS is a leading Indian export company specializing in the global distribution of high-quality processed food products. Based in India, a country known for its rich agricultural heritage and diverse culinary traditions, we bring the authentic taste of Indian flavors to international markets.</p>
                            <ul>
                                <p>Our product range includes ready-to-eat meals, frozen foods, spices & condiments, pickles, snacks, sauces, canned fruits & vegetables, and other value-added food products, all manufactured under strict quality and hygiene standards. We work closely with certified food processing units and follow international food safety norms, including FSSAI, ISO, HACCP, and FDA (as applicable).</p>
                                <p>At HANCCHATE SONS, our mission is to deliver nutritious, flavorful, and shelf-stable Indian foods to retailers, wholesalers, and food service providers across the globe. We pride ourselves on reliability, consistency, and a customer-centric approach. Whether you're looking to source bulk processed foods or develop private-label products, we offer flexible and scalable solutions tailored to your market needs.</p>
                                <h4>Key Export Markets: USA, UK, Canada, Middle East, Australia, Europe, Africa, and Southeast Asia.</h4>

                                <h3 class="h4 mb-0 mt-1 mb-2">Why Choose Us:</h3>
                                <li><strong>Wide range of authentic Indian processed food products</strong></li>
                                <li><strong>Competitive pricing with strong logistical support</strong></li>
                                <li><strong>Stringent quality assurance and global certifications</strong></li>
                                <li><strong>Customized packaging and private labeling available</strong></li>
                                <li><strong>Experience the taste of India—delivered with care, quality, and commitment.</strong></li>

                            </ul>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 powders wow fadeInUp" data-wow-delay="350ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/moringa.png') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Herbal</h3>
                        <div class="product_desc">
                            <p>We are a trusted Indian export company specializing in a premium range of herbal and eco-friendly products. Rooted in India’s rich tradition of natural wellness and sustainability, we export high-quality Cow Dung Products, Moringa Products, and Ayurvedic Herbs to global markets.</p>
                            <ul>
                                <h3 class="h4 mb-0 mt-1 mb-2">Why Choose Us:</h3>
                                <li><strong>Cow Dung Products: </strong>Eco-friendly and spiritually significant items such as cow dung cakes, incense, compost, and natural fertilizers — ideal for organic farming, rituals, and sustainable living.</li>

                                <li><strong>Moringa Products: </strong>A range of nutrient-rich Moringa offerings including powder, capsules, oil, and tea – widely known for their health benefits, antioxidant properties, and natural vitality boost.</li>

                                <li><strong>Ayurvedic Herbs: </strong>A carefully curated selection of potent Ayurvedic herbs like Ashwagandha, Tulsi, Shatavari, and more – ethically sourced and processed to retain maximum medicinal value.</li>

                            </ul>
                            <P>A carefully curated selection of potent Ayurvedic herbs like Ashwagandha, Tulsi, Shatavari, and more – ethically sourced and processed to retain maximum medicinal value.</P>
                            <h4>Experience the power of India’s ancient wisdom — naturally delivered.</h4>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 powders wow fadeInUp" data-wow-delay="500ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/scraep.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Scraps</h3>
                        <div class="product_desc">
                            <p>HANCCHATE SONS is a leading import company based in India, specializing in the import of high-quality scrap materials from around the world. We are committed to supporting sustainable industrial growth by sourcing and supplying various types of recyclable scrap—such as metal scrap (ferrous and non-ferrous), OCC scrap, UBC scrap, HMS scrap, rubber scrap, copper scrap, brass scrap, zinc scrap, nickel scrap, tin scrap and aluminum scrap—to manufacturers and recycling units across India.</p>
                            <p>With a strong global network of trusted suppliers and a deep understanding of international trade regulations, we ensure timely delivery, consistent quality, and competitive pricing. Our operations comply with all environmental and government regulations in India, promoting responsible recycling and waste management practices.</p>
                            <p>At HANCCHATE SONS, we believe in turning waste into opportunity by bridging global resources with India’s growing demand for raw materials in manufacturing and infrastructure.</p>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 powders wow fadeInUp" data-wow-delay="500ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/hadicraft.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Handicrafts</h3>
                        <div class="product_desc">
                            <p>At HANCCHATE SONS, we are proud ambassadors of India’s rich cultural heritage, specializing in the export of exquisite handcrafted products to global markets. Based in the heart of India, our company collaborates with skilled artisans from across the country to bring authentic, high-quality handicrafts to international buyers.</p>

                            <p>From intricate wood carvings and traditional textiles to metalware, pottery, and decorative art pieces, our diverse product range reflects the vibrant traditions and craftsmanship of India. Each item is meticulously handmade, blending age-old techniques with contemporary design to meet global standards of style and quality.</p>

                            <p>With a strong commitment to ethical sourcing, sustainability, and customer satisfaction, [Your Company Name] has built a reputation for reliability, timely delivery, and unmatched craftsmanship. We serve retailers, wholesalers, interior designers, and lifestyle brands around the world who value authenticity, artistry, and cultural richness.</p>

                            <p>Let us help you bring the spirit of India into your market — one handcrafted piece at a time.</p>
                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6 col-lg-4 mt-2-2 powders wow fadeInUp" data-wow-delay="500ms">
                <article class="card card-style05 h-100">
                    <div class="blog-img position-relative overflow-hidden">
                        <img src="{{ asset('front_assets/img/products/marinproduct.jpg') }}" loading="lazy" class="radius-top" alt="...">
                    </div>
                    <div class="card-body position-relative pt-1-9 pb-1-9 pb-xl-2-6 px-1-9 px-xl-2-4">
                        <a href="#" class="display-31">Best Quality</a>
                        <h3 class="h4 mb-0 mt-1 mb-2">Marine Products</h3>
                        <div class="product_desc">
                            <p>At HANCCHATE SONS, we are a trusted exporter of premium marine products from India, delivering quality seafood to global markets. With access to India’s rich and diverse coastline, we specialize in sourcing and exporting a wide range of fresh, frozen, and processed marine products including shrimp, squid, cuttlefish, octopus, crabs, and various fish species.</p>

                            <p>Our commitment to sustainability, hygiene, and international quality standards ensures that every product we export meets the rigorous expectations of our global clientele. Partnering with certified processing units and leveraging state-of-the-art cold chain logistics, we ensure freshness and reliability in every shipment.</p>

                            <p>With a focus on customer satisfaction and long-term partnerships, HANCCHATE SONS continues to grow as a leading name in India's seafood export industry, proudly representing the country’s marine bounty to the world.</p>

                        </div>
                        <span class="read_more" style="display: inline-block;">Read More</span>
                    </div>
                </article>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- TESTIMONIALS
        ================================================== -->
<section class="testimonials-style01">
    <div class="container">
        <div class="row align-items-xxl-center position-relative z-index-9 mt-n1-9">
            <div class="col-lg-6 mt-1-9">
                <div class="ps-xl-14 position-relative">
                    <img src="{{ asset('front_assets/img/content/testimonial-01.jpg') }}" loading="lazy" alt="...">
                    <div class="left-box d-none d-sm-block">
                        <div class="inner-box">
                            <h1>4.28</h1>
                            <div>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                            <span class="text-dark font-weight-700">2467 Reviews</span>
                            <div class="box-tag">Genuine Company</div>
                        </div>
                        <img src="{{ asset('front_assets/img/logos/logo.png') }}" loading="lazy" alt="..." class="mb-4" style="width: 75%;">
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 mt-1-9">
                <div class="section-title01 mb-1-6 mb-md-2-6">
                    <h2 class="display-5 font-weight-800 mb-md-0">
                        <span>Customers</span>
                        <span class="text-primary">Feedback</span>
                    </h2>
                </div>
                <div class="testimonial-carousel-two owl-theme owl-carousel">
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">We’ve been importing your frozen seafood and prawns for two seasons — always fresh, properly packed, and on-time.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Fatima R.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The organic spices and herbs we ordered were rich in aroma and quality. We highly recommend you as a trusted supplier.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Ahmed S.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The shipment of roasted coffee beans arrived on schedule and the flavor quality is excellent — our café customers love it.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Thomas W.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your premium basmati rice and pulses have consistently met our supermarket standards. Packaging and freshness are outstanding.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Khalid A.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your mango pulp and fruit beverages have added real value to our product line. Pricing and service are unmatched.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Linda G.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The frozen fish fillets arrived in perfect condition despite the long transit. Truly reliable cold-chain logistics.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Victor M.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your cotton garments are well-stitched and delivered as per international quality standards. Repeat orders are already on the way.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Anna K.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Very happy with the ready-made ethnic wear collection — fashionable, well-priced, and delivered on time.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Daniel C.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The hand-woven shawls and scarves were a big hit in our boutique — vibrant colors and superb craftsmanship.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Johan P.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The leather handbags and wallets we sourced are of impeccable quality. Our customers love the durability and finish.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Sophie L.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your home textiles and organic cotton bed linens are selling very well. Packaging is elegant and eco-friendly.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Arif K.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The handcrafted wooden décor items we ordered were beautifully finished and well-packed for export.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Lim J.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                       <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your ayurvedic essential oils and herbal soaps are a great addition to our wellness line — authentic and natural.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Nur A.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                       <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The eco-friendly bamboo handicrafts exceeded our expectations in quality and durability.”</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr.Wong K.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                       <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">We appreciate your timely delivery of herbal teas and immunity boosters — they’re popular in our retail stores.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Faisal R.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The hand-embroidered handicrafts reflect true craftsmanship. Our clients admire the authenticity.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Omar M.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">Your ayurvedic skincare range has been very well received in our wellness chain. Safe, effective, and beautifully presented.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Natalia S.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">The natural honey and organic spices were premium quality — exactly what our consumers demand.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Marco B.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">We’ve loved partnering with you for organic herbal teas and dried flowers — consistent quality and fast shipping.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Ms. Fatou D.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-lg-2-5">
                        <p class="w-lg-85 mb-1-6">We sourced tea and herbal infusions — packaging was elegant and retail-ready, saving us a lot of time.</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('front_assets/img/avatar/avtar121.jpg') }}" loading="lazy" alt="..." class="rounded-circle w-90px">
                            </div>
                            <div class="flex-grow-1">
                                <div class="display-27"><span class="font-weight-800">Mr. Pierre L.</div>
                                <div>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('page_script')

<script>
    (function($) {
        $(".read_more").click(function() {
            var TextValue = $(this).text();
            if (TextValue == "Read More") {
                $(this).text("Read Less");
                $(this).siblings(".product_desc").css({
                    'overflow': 'visible',
                    'max-height': '100%'
                });
            } else {
                $(this).text("Read More");
                $(this).siblings(".product_desc").css({
                    'overflow': 'hidden',
                    'max-height': '75px'
                });
            }
        });
    })(jQuery);
</script>
@endsection