<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KnowExToday Pizzeria - Authentic Wood-Fired Pizza & Italian Cuisine</title>
    <meta name="description" content="KnowExToday Pizzeria serves authentic wood-fired pizzas, fresh pasta, and traditional Italian dishes. Family-owned restaurant with over 25 years of culinary excellence in the heart of the city.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .kxt847_body_wrapper {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #fdf6e3;
        }

        .nav923_header_section {
            background: linear-gradient(135deg, #d35400, #e67e22);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav923_container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo456_brand {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .menu789_navigation {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .menu789_navigation a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .menu789_navigation a:hover {
            color: #f39c12;
        }

        .hero234_main_section {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/315755/pexels-photo-315755.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero234_content {
            max-width: 800px;
            padding: 2rem;
        }

        .hero234_title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero234_subtitle {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .btn567_primary {
            background: #e67e22;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn567_primary:hover {
            background: #d35400;
        }

        .section891_container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .about345_section {
            background: #fff;
            padding: 4rem 0;
        }

        .about345_grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about345_text h2 {
            font-size: 2.5rem;
            color: #d35400;
            margin-bottom: 1.5rem;
        }

        .about345_text p {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            text-align: justify;
        }

        .about345_image {
            text-align: center;
        }

        .about345_image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .history672_section {
            background: linear-gradient(45deg, #ecf0f1, #bdc3c7);
            padding: 4rem 0;
        }

        .history672_timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline834_item {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            position: relative;
        }

        .timeline834_year {
            background: #e67e22;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .specialties456_section {
            background: #fff;
            padding: 4rem 0;
        }

        .specialties456_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .specialty789_card {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .specialty789_card:hover {
            transform: translateY(-5px);
        }

        .specialty789_card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .specialty789_card h3 {
            color: #d35400;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .ingredients123_section {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 4rem 0;
        }

        .ingredients123_content {
            text-align: center;
        }

        .ingredients123_content h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            color: #f39c12;
        }

        .ingredients123_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .ingredient567_item {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .reviews890_section {
            background: #fff;
            padding: 4rem 0;
        }

        .reviews890_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review234_card {
            background: linear-gradient(135deg, #fff5f5, #ffe8e8);
            padding: 2rem;
            border-radius: 15px;
            border-left: 5px solid #e67e22;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .review234_stars {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review234_text {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        .review234_author {
            font-weight: bold;
            color: #d35400;
        }

        .process456_section {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            padding: 4rem 0;
        }

        .process456_steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .step789_item {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .step789_number {
            background: #e67e22;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .community123_section {
            background: #fff;
            padding: 4rem 0;
        }

        .community123_content {
            text-align: center;
        }

        .community123_content h2 {
            font-size: 2.5rem;
            color: #d35400;
            margin-bottom: 2rem;
        }

        .community123_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .community567_card {
            background: linear-gradient(135deg, #e8f5e8, #d4edda);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .footer890_section {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer890_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer890_column h3 {
            color: #f39c12;
            margin-bottom: 1rem;
        }

        .footer890_column p, .footer890_column a {
            color: #ecf0f1;
            text-decoration: none;
            margin-bottom: 0.5rem;
            display: block;
        }

        .footer890_column a:hover {
            color: #f39c12;
        }

        .phone234_link {
            color: #f39c12 !important;
            font-weight: bold;
        }

        .footer890_bottom {
            border-top: 1px solid #34495e;
            padding-top: 1rem;
            text-align: center;
            color: #95a5a6;
        }

        .modal567_overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal567_content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal567_close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .section891_title {
            text-align: center;
            font-size: 2.5rem;
            color: #d35400;
            margin-bottom: 3rem;
        }

        @media (max-width: 768px) {
            .menu789_navigation {
                display: none;
            }
            
            .hero234_title {
                font-size: 2.5rem;
            }
            
            .about345_grid {
                grid-template-columns: 1fr;
            }
            
            .nav923_container {
                padding: 0 1rem;
            }
            
            .section891_container {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body class="kxt847_body_wrapper">
    <header class="nav923_header_section">
        <div class="nav923_container">
            <a href="#home" class="logo456_brand">KnowExToday Pizzeria</a>
            <nav>
                <ul class="menu789_navigation">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#history">History</a></li>
                    <li><a href="#specialties">Specialties</a></li>
                    <li><a href="#ingredients">Ingredients</a></li>
                    <li><a href="#process">Process</a></li>
                    <li><a href="#community">Community</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero234_main_section">
        <div class="hero234_content">
            <h1 class="hero234_title">KnowExToday Pizzeria</h1>
            <p class="hero234_subtitle">Authentic Wood-Fired Pizza & Traditional Italian Cuisine</p>
            <a href="#about" class="btn567_primary">Discover Our Story</a>
        </div>
    </section>

    <section id="about" class="about345_section">
        <div class="section891_container">
            <div class="about345_grid">
                <div class="about345_text">
                    <h2>Welcome to Our Family Kitchen</h2>
                    <p>At KnowExToday Pizzeria, we believe that great food brings people together. Our family-owned restaurant has been serving the community with authentic Italian flavors and wood-fired pizzas for over two decades. Every dish is crafted with passion, using traditional recipes passed down through generations.</p>
                    <p>Our commitment to quality starts with sourcing the finest ingredients from local farms and trusted suppliers. From our hand-tossed dough made fresh daily to our signature tomato sauce simmered for hours, every element is carefully prepared to deliver an unforgettable dining experience.</p>
                    <p>We take pride in creating a warm, welcoming atmosphere where families and friends can gather to enjoy exceptional food and create lasting memories. Our wood-fired oven, imported directly from Italy, gives our pizzas that distinctive smoky flavor and perfectly crispy crust that keeps our customers coming back.</p>
                </div>
                <div class="about345_image">
                    <img src="https://images.pexels.com/photos/1566837/pexels-photo-1566837.jpeg" alt="Wood-fired pizza oven">
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history672_section">
        <div class="section891_container">
            <h2 class="section891_title">Our Journey Through Time</h2>
            <div class="history672_timeline">
                <div class="timeline834_item">
                    <div class="timeline834_year">1998</div>
                    <h3>The Beginning</h3>
                    <p>Giuseppe and Maria Rossi opened the first KnowExToday Pizzeria in a small storefront with just six tables and a dream to share authentic Italian cuisine with their new community. Armed with family recipes from their hometown in Naples, they began their culinary journey.</p>
                </div>
                <div class="timeline834_item">
                    <div class="timeline834_year">2003</div>
                    <h3>Growing Recognition</h3>
                    <p>After five years of dedication and word-of-mouth recommendations, KnowExToday Pizzeria was featured in the local newspaper as "Best Hidden Gem" and began attracting food enthusiasts from neighboring cities. The restaurant expanded to accommodate growing demand.</p>
                </div>
                <div class="timeline834_item">
                    <div class="timeline834_year">2008</div>
                    <h3>The Wood-Fired Revolution</h3>
                    <p>We imported our first authentic wood-fired oven from Naples, Italy. This game-changing addition allowed us to achieve the perfect 900-degree temperature needed for traditional Neapolitan pizza, setting us apart from other local establishments.</p>
                </div>
                <div class="timeline834_item">
                    <div class="timeline834_year">2015</div>
                    <h3>Second Generation</h3>
                    <p>The Rossi children, Marco and Sofia, joined the family business, bringing fresh ideas while maintaining the traditional values. They introduced new seasonal menu items and expanded our catering services to serve the growing community.</p>
                </div>
                <div class="timeline834_item">
                    <div class="timeline834_year">2023</div>
                    <h3>25 Years Strong</h3>
                    <p>Today, KnowExToday Pizzeria continues to thrive as a cornerstone of the community. We've served over 500,000 customers while maintaining our commitment to quality, authenticity, and the warm hospitality that defines our family legacy.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialties456_section">
        <div class="section891_container">
            <h2 class="section891_title">Our Signature Specialties</h2>
            <div class="specialties456_grid">
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/2147491/pexels-photo-2147491.jpeg" alt="Margherita Pizza">
                    <h3>Classic Margherita</h3>
                    <p>Our most beloved creation featuring San Marzano tomatoes, fresh mozzarella di bufala, and aromatic basil leaves. This timeless combination represents the colors of the Italian flag and delivers pure, authentic flavors in every bite.</p>
                </div>
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/1653877/pexels-photo-1653877.jpeg" alt="Quattro Stagioni Pizza">
                    <h3>Quattro Stagioni</h3>
                    <p>A masterpiece representing the four seasons with artichokes, mushrooms, ham, and olives. Each quarter tells a different story while harmoniously coming together on our perfectly charred wood-fired crust.</p>
                </div>
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/1146760/pexels-photo-1146760.jpeg" alt="Fresh Pasta">
                    <h3>Handmade Pasta</h3>
                    <p>Our pasta is made fresh daily using traditional techniques and the finest semolina flour. From silky fettuccine to delicate ravioli, each strand is crafted with care and served with our signature sauces made from scratch.</p>
                </div>
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/1633525/pexels-photo-1633525.jpeg" alt="Antipasto Platter">
                    <h3>Antipasto Della Casa</h3>
                    <p>A generous selection of cured meats, aged cheeses, marinated vegetables, and olives. This traditional Italian starter showcases the finest imported ingredients and sets the perfect tone for your dining experience.</p>
                </div>
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/1437267/pexels-photo-1437267.jpeg" alt="Tiramisu">
                    <h3>Homemade Tiramisu</h3>
                    <p>Our signature dessert features layers of coffee-soaked ladyfingers and mascarpone cream, dusted with cocoa powder. Made fresh daily using Maria's original family recipe, it's the perfect sweet ending to your meal.</p>
                </div>
                <div class="specialty789_card">
                    <img src="https://images.pexels.com/photos/1279330/pexels-photo-1279330.jpeg" alt="Calzone">
                    <h3>Traditional Calzone</h3>
                    <p>A folded pizza pocket filled with ricotta, mozzarella, and your choice of ingredients. Baked to golden perfection in our wood-fired oven, creating a crispy exterior that gives way to melted cheese and savory fillings.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="ingredients" class="ingredients123_section">
        <div class="section891_container">
            <div class="ingredients123_content">
                <h2>Quality Ingredients Make the Difference</h2>
                <p>We source only the finest ingredients to ensure every dish meets our exacting standards. Our commitment to quality means partnering with trusted suppliers and local farms to bring you the freshest flavors.</p>
                <div class="ingredients123_grid">
                    <div class="ingredient567_item">
                        <h3>San Marzano Tomatoes</h3>
                        <p>Imported directly from the volcanic soil of Mount Vesuvius, these tomatoes provide the sweet, rich flavor that makes our sauce extraordinary.</p>
                    </div>
                    <div class="ingredient567_item">
                        <h3>Buffalo Mozzarella</h3>
                        <p>Creamy, fresh mozzarella di bufala from Campania region, delivered weekly to ensure optimal taste and texture in every bite.</p>
                    </div>
                    <div class="ingredient567_item">
                        <h3>Extra Virgin Olive Oil</h3>
                        <p>Cold-pressed olive oil from century-old groves in Tuscany, adding depth and richness to our dishes with its distinctive peppery finish.</p>
                    </div>
                    <div class="ingredient567_item">
                        <h3>Organic Flour</h3>
                        <p>Stone-ground organic flour creates the foundation for our pizza dough and pasta, providing superior texture and authentic Italian taste.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process456_section">
        <div class="section891_container">
            <h2 class="section891_title">Our Time-Honored Process</h2>
            <div class="process456_steps">
                <div class="step789_item">
                    <div class="step789_number">1</div>
                    <h3>Dough Preparation</h3>
                    <p>Our pizza dough begins its journey 24 hours before service. We combine organic flour, filtered water, sea salt, and wild yeast, then allow it to slowly ferment for optimal flavor development and digestibility.</p>
                </div>
                <div class="step789_item">
                    <div class="step789_number">2</div>
                    <h3>Sauce Creation</h3>
                    <p>Every morning, we prepare our signature tomato sauce using San Marzano tomatoes, fresh herbs, and extra virgin olive oil. The sauce simmers gently to concentrate flavors while maintaining its bright, fresh taste.</p>
                </div>
                <div class="step789_item">
                    <div class="step789_number">3</div>
                    <h3>Hand Stretching</h3>
                    <p>Each pizza base is hand-stretched by our skilled pizzaiolos, creating the perfect balance of thin center and puffy cornicione (crust edge). This traditional technique ensures even cooking and authentic texture.</p>
                </div>
                <div class="step789_item">
                    <div class="step789_number">4</div>
                    <h3>Wood-Fire Magic</h3>
                    <p>Our imported Italian oven reaches temperatures of 900°F, cooking each pizza in just 90 seconds. The intense heat creates the characteristic leopard-spotted crust and perfectly melted toppings that define authentic Neapolitan pizza.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="community" class="community123_section">
        <div class="section891_container">
            <div class="community123_content">
                <h2>Part of the Community</h2>
                <p>KnowExToday Pizzeria is more than just a restaurant – we're an integral part of the community fabric. We believe in giving back and supporting local initiatives that make our neighborhood stronger.</p>
                <div class="community123_grid">
                    <div class="community567_card">
                        <h3>Local School Partnerships</h3>
                        <p>We sponsor the annual school fundraising events and provide pizza parties for academic achievements. Education is important to us, and we're proud to support our future leaders.</p>
                    </div>
                    <div class="community567_card">
                        <h3>Charity Events</h3>
                        <p>Every month, we host charity nights where a portion of proceeds goes to local food banks and community organizations. Together, we've raised over $50,000 for various causes.</p>
                    </div>
                    <div class="community567_card">
                        <h3>Local Sourcing</h3>
                        <p>We partner with nearby farms for fresh vegetables and herbs, supporting local agriculture while ensuring the freshest ingredients for our customers. It's a win-win for everyone.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews890_section">
        <div class="section891_container">
            <h2 class="section891_title">What Our Customers Say</h2>
            <div class="reviews890_grid">
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"Absolutely incredible! The wood-fired pizza here is the closest thing to authentic Neapolitan pizza I've had outside of Italy. The crust is perfectly charred, and the ingredients taste so fresh. The family that runs this place clearly cares about quality."</p>
                    <p class="review234_author">- Sarah Mitchell</p>
                </div>
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"Been coming here for 15 years and it never disappoints. The consistency is remarkable – every visit feels like coming home. The tiramisu is absolutely divine, and the staff treats you like family. Highly recommend!"</p>
                    <p class="review234_author">- Robert Chen</p>
                </div>
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"The pasta here is phenomenal! You can tell it's made fresh daily. The carbonara is creamy perfection, and the atmosphere is warm and inviting. Perfect for date nights or family dinners."</p>
                    <p class="review234_author">- Jennifer Rodriguez</p>
                </div>
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"As someone who's traveled extensively through Italy, I can confidently say this place serves authentic Italian food. The attention to detail is impressive, from the imported ingredients to the traditional cooking methods."</p>
                    <p class="review234_author">- Michael Thompson</p>
                </div>
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"The antipasto platter is a work of art! So many delicious flavors and textures. The service is always friendly, and you can see the passion they put into every dish. This is our go-to spot for special occasions."</p>
                    <p class="review234_author">- Lisa Anderson</p>
                </div>
                <div class="review234_card">
                    <div class="review234_stars">★★★★★</div>
                    <p class="review234_text">"Outstanding food and service! The calzone was perfectly crispy on the outside and loaded with delicious fillings. The wood-fired oven really makes a difference. Can't wait to come back and try more dishes!"</p>
                    <p class="review234_author">- David Wilson</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="footer890_section">
        <div class="section891_container">
            <div class="footer890_grid">
                <div class="footer890_column">
                    <h3>Contact Information</h3>
                    <p>📍 1247 Oak Street, Downtown District</p>
                    <p>📧 info@knowextodaypizzeria.com</p>
                    <a href="tel:+15551234567" class="phone234_link">📞 (555) 123-4567</a>
                    <p>🕒 Mon-Thu: 11am-10pm</p>
                    <p>🕒 Fri-Sat: 11am-11pm</p>
                    <p>🕒 Sun: 12pm-9pm</p>
                </div>
                <div class="footer890_column">
                    <h3>Quick Links</h3>
                    <a href="#about">About Us</a>
                    <a href="#specialties">Our Menu</a>
                    <a href="#history">Our Story</a>
                    <a href="#community">Community</a>
                    <a href="javascript:void(0)" onclick="openModal('privacy')">Privacy Policy</a>
                    <a href="javascript:void(0)" onclick="openModal('terms')">Terms of Service</a>
                </div>
                <div class="footer890_column">
                    <h3>Follow Our Journey</h3>
                    <p>Stay updated with our latest creations, seasonal specials, and community events. We love sharing our passion for authentic Italian cuisine with our extended family of food lovers.</p>
                
                    <p>Join us for cooking classes, wine tastings, and special events throughout the year.</p>
                </div>
                <div class="footer890_column">
                    <h3>Catering Services</h3>
                    <p>Planning a special event? Let KnowExToday Pizzeria bring authentic Italian flavors to your celebration. We offer full catering services for:</p>
                    <p>• Corporate Events</p>
                    <p>• Wedding Receptions</p>
                    <p>• Birthday Parties</p>
                    <p>• Family Gatherings</p>
                    <a href="tel:+15551234567" class="phone234_link">Call for Catering Quotes</a>
                </div>
            </div>
            <div class="footer890_bottom">
                <p>© 2024 KnowExToday Pizzeria. All rights reserved. | Serving authentic Italian cuisine since 1998</p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="modal567_overlay">
        <div class="modal567_content">
            <button class="modal567_close" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At KnowExToday Pizzeria, we respect your privacy and are committed to protecting your personal information. We collect information you provide directly to us, such as when you make a reservation, place an order, or contact us.</p>
            
            <h3>Types of Information</h3>
            <ul>
                <li>Contact information (name, email, phone number)</li>
                <li>Reservation and order details</li>
                <li>Payment information (processed securely through third-party providers)</li>
                <li>Dietary preferences and special requests</li>
            </ul>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process your orders and reservations</li>
                <li>Communicate with you about your dining experience</li>
                <li>Send promotional offers and updates (with your consent)</li>
                <li>Improve our services and menu offerings</li>
                <li>Comply with legal obligations</li>
            </ul>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:</p>
            <ul>
                <li>With service providers who assist in our operations</li>
                <li>When required by law or to protect our rights</li>
                <li>With your explicit consent</li>
            </ul>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to:</p>
            <ul>
                <li>Access and update your personal information</li>
                <li>Request deletion of your data</li>
                <li>Opt-out of marketing communications</li>
                <li>Request a copy of your data</li>
            </ul>
            
            <h3>Cookies and Tracking</h3>
            <p>Our website may use cookies to enhance your browsing experience. You can control cookie settings through your browser preferences.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at:</p>
            <p>Email: privacy@knowextodaypizzeria.com</p>
            <p>Phone: (555) 123-4567</p>
            <p>Address: 1247 Oak Street, Downtown District</p>
            
            <h3>Changes to This Policy</h3>
            <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on our website with an updated effective date.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="termsModal" class="modal567_overlay">
        <div class="modal567_content">
            <button class="modal567_close" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By dining at KnowExToday Pizzeria or using our services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
            
            <h3>Restaurant Services</h3>
            <p>KnowExToday Pizzeria provides dining, takeout, delivery, and catering services. We reserve the right to modify our menu, hours of operation, and services at any time without prior notice.</p>
            
            <h3>Reservations and Seating</h3>
            <ul>
                <li>Reservations are recommended but not required</li>
                <li>We hold reservations for 15 minutes past the scheduled time</li>
                <li>Large parties (8+ people) may require a deposit</li>
                <li>Seating is subject to availability</li>
            </ul>
            
            <h3>Orders and Payment</h3>
            <ul>
                <li>All orders are subject to availability of ingredients</li>
                <li>Payment is due at the time of service</li>
                <li>We accept cash, credit cards, and digital payments</li>
                <li>Automatic gratuity may be added to parties of 6 or more</li>
            </ul>
            
            <h3>Cancellation Policy</h3>
            <p>For catering orders and large party reservations:</p>
            <ul>
                <li>Cancellations must be made at least 24 hours in advance</li>
                <li>Deposits may be non-refundable for same-day cancellations</li>
                <li>Weather-related cancellations will be handled case-by-case</li>
            </ul>
            
            <h3>Food Allergies and Dietary Restrictions</h3>
            <p>Please inform our staff of any food allergies or dietary restrictions. While we take precautions, we cannot guarantee that our food is free from allergens due to shared cooking and preparation areas.</p>
            
            <h3>Conduct and Behavior</h3>
            <p>We reserve the right to refuse service to anyone who:</p>
            <ul>
                <li>Behaves inappropriately or disruptively</li>
                <li>Appears intoxicated</li>
                <li>Violates health and safety guidelines</li>
                <li>Damages restaurant property</li>
            </ul>
            
            <h3>Liability Limitations</h3>
            <p>KnowExToday Pizzeria's liability is limited to the cost of the meal or service provided. We are not responsible for:</p>
            <ul>
                <li>Personal injuries not caused by our negligence</li>
                <li>Loss or damage to personal property</li>
                <li>Indirect or consequential damages</li>
            </ul>
            
            <h3>Intellectual Property</h3>
            <p>All recipes, menu items, restaurant name, and branding are the intellectual property of KnowExToday Pizzeria. Unauthorized use is prohibited.</p>
            
            <h3>Catering Terms</h3>
            <ul>
                <li>Catering orders require 48-hour advance notice</li>
                <li>Delivery fees apply based on distance and order size</li>
                <li>Setup and cleanup services available for additional fees</li>
                <li>Client is responsible for providing adequate serving space and utilities</li>
            </ul>
            
            <h3>Dispute Resolution</h3>
            <p>Any disputes arising from these terms will be resolved through good faith negotiation. If necessary, disputes will be handled through binding arbitration in accordance with local laws.</p>
            
            <h3>Modifications</h3>
            <p>We reserve the right to modify these Terms of Service at any time. Changes will be effective immediately upon posting on our website or premises.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these Terms of Service, contact us at:</p>
            <p>Email: legal@knowextodaypizzeria.com</p>
            <p>Phone: (555) 123-4567</p>
            <p>Address: 1247 Oak Street, Downtown District</p>
            
            <h3>Severability</h3>
            <p>If any provision of these terms is found to be unenforceable, the remaining provisions will continue in full force and effect.</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal567_overlay')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal567_overlay');
                modals.forEach(modal => {
                    if (modal.style.display === 'block') {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }
                });
            }
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.specialty789_card, .timeline834_item, .review234_card, .step789_item, .community567_card');
            
            animatedElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Header background change on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.nav923_header_section');
            if (window.scrollY > 100) {
                header.style.background = 'linear-gradient(135deg, #c0392b, #d35400)';
            } else {
                header.style.background = 'linear-gradient(135deg, #d35400, #e67e22)';
            }
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
            document.body.style.transition = 'opacity 0.5s ease-in-out';
        });

        // Initialize page
        document.body.style.opacity = '0';
    </script>
</body>
</html>
