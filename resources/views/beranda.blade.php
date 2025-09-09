<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CEIN - Skincare Products</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            padding-top: 70px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header {
            background: #4a4a4a;
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .nav-icons {
            display: flex;
            gap: 20px;
            color: white;
            align-items: center;
        }

        .nav-icons span {
            cursor: pointer;
            padding: 5px;
            position: relative;
        }
        
        .product-section {
            padding: 80px 0;
            background: white;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-category {
            color: #8a7a6b;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .section-title {
            font-size: 32px;
            font-weight: 300;
            color: #333;
            margin-bottom: 15px;
        }
        
        .section-description {
            color: #666;
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }
        
        .product-card {
            text-align: center;
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #f5f2ee 0%, #e8ddd4 100%);
            border-radius: 15px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
        }
        
        .product-image.no-image::before {
            content: '';
            position: absolute;
            width: 60px;
            height: 80px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1;
        }
        
        .product-image.no-image::after {
            content: 'CEIN';
            position: absolute;
            color: #8a7a6b;
            font-size: 12px;
            font-weight: 500;
            z-index: 2;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        
        .product-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 14px;
            color: #888;
        }
        
        .product-price {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .add-to-cart {
            width: 100%;
            background: #333;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .inspiration {
            background: linear-gradient(135deg, #e8ddd4 0%, #d4c4b0 100%);
            padding: 80px 0;
            text-align: center;
        }
        
        .inspiration-quote {
            font-size: 24px;
            font-weight: 300;
            color: #333;
            max-width: 600px;
            margin: 0 auto 10px;
            line-height: 1.4;
        }
        
        .inspiration-author {
            font-size: 12px;
            color: #8a7a6b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .footer {
            background: #333;
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-bottom {
            border-top: 1px solid #555;
            padding-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="/" class="logo">CEIN</a>
                <div class="nav-icons">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        <span class="cart-count">0</span>
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </span>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero-section">
        <div class="container">
            <div class="hero-layout">
                <div class="hero-text">
                    <div class="hero-subtitle">Treat Your Body Like Your Face</div>
                    <h1 class="hero-title">Highly Effective Body Care</h1>
                    <p class="hero-description">
                        A combination of nature and advanced technology. Vegan, natural, skin-friendly and rich in effective biotechnical ingredients.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="product-section">
        <div class="container">
            <div class="section-header">
                <div class="section-category">Pursley Seed Skin Care</div>
                <h2 class="section-title">Supreme Skin Fortification</h2>
                <p class="section-description">
                    Discover our potent antioxidant-rich Pursley Seed Skin Care, perfect for all skin types.
                </p>
            </div>
            <div class="product-grid">
                @foreach ($pursley_products as $product)
                    <div class="product-card">
                        <a href="#" style="text-decoration: none; color: inherit;">
                            <div class="product-image @if(empty($product['image_url'])) no-image @endif">
                                @if(!empty($product['image_url']))
                                    <img src="{{ asset($product['image_url']) }}" alt="{{ $product['name'] }}">
                                @endif
                            </div>
                            <h3 class="product-name">{{ $product['name'] }}</h3>
                            <p class="product-description">{{ $product['short_description'] }}</p>
                            <div class="product-details">
                                <span>{{ $product['volume'] }}</span>
                                <span class="product-stock">Stock: {{ $product['stock_quantity'] }}</span>
                            </div>
                            <div class="product-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                        </a>
                        <button class="add-to-cart" @if($product['stock_quantity'] <= 0) disabled @endif>
                            @if($product['stock_quantity'] <= 0) Out of Stock @else Add to cart @endif
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="product-section natural-care">
        <div class="container">
            <div class="section-header">
                <div class="section-category">Pure Radiance</div>
                <h2 class="section-title">Natural Face Care for Visible Transformation</h2>
                <p class="section-description">
                    Our natural face care is based on pure ingredients and biotechnological plant power, 
                    designed to transform your skin and provide visible results—naturally.
                </p>
            </div>
            <div class="product-grid">
                @foreach ($radiance_products as $product)
                    <div class="product-card">
                        <a href="#" style="text-decoration: none; color: inherit;">
                            <div class="product-image @if(empty($product['image_url'])) no-image @endif">
                                @if(!empty($product['image_url']))
                                    <img src="{{ asset($product['image_url']) }}" alt="{{ $product['name'] }}">
                                @endif
                            </div>
                            <h3 class="product-name">{{ $product['name'] }}</h3>
                            <p class="product-description">{{ $product['short_description'] }}</p>
                            <div class="product-details">
                                <span>{{ $product['volume'] }}</span>
                                <span class="product-stock">Stock: {{ $product['stock_quantity'] }}</span>
                            </div>
                            <div class="product-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                        </a>
                        <button class="add-to-cart" @if($product['stock_quantity'] <= 0) disabled @endif>
                            @if($product['stock_quantity'] <= 0) Out of Stock @else Add to cart @endif
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="inspiration">
        <div class="container">
            <p class="inspiration-quote">
                Countless answers lie within nature's genius, 
                awaiting our exploration and engagement.
            </p>
            <div class="inspiration-author">The Future of Natural Skincare</div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Story</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Shipping</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 CEIN Skincare. All Rights Reserved.</p>
                <div class="footer-links">
                    <a href="#">Sitemap</a>
                    <a href="#">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
    </script>
</body>
</html>