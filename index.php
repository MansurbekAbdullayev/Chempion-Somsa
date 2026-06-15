<?php
$host = "sql200.infinityfree.com";
$username = "if0_40490056";
$password = "iwKuaAmnFc9R2m";
$dbname = "if0_40490056_jigar";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$categories_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

$products_stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
");
$products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

$products_json = json_encode($products);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chempion Somsa — Mazali tandir somsa va yetkazib berish</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Nunito:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* =============================================
           RESET & ROOT
        ============================================= */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --gold: #FFD54A;
            --gold-dark: #F9A825;
            --gold-light: #FFF8DC;
            --red: #d71920;
            --red-dark: #C62828;
            --red-light: #FFEBEE;
            --green: #66BB6A;
            --green-dark: #388E3C;
            --sky: #E3F2FD;
            --sky-deep: #BBDEFB;
            --bg: #f5f5f5;
            --header-bg: #f9f6ef;
            --white: #ffffff;
            --text: #1A1A2E;
            --text-mid: #4A4A6A;
            --text-light: #9090A8;
            --border: #ead9b0;
            --shadow-card: 0 8px 32px rgba(26,26,46,.08);
            --shadow-hover: 0 20px 48px rgba(26,26,46,.14);
            --radius: 20px;
            --radius-lg: 28px;
            --radius-pill: 50px;

            /* Responsive spacing tokens */
            --header-px: clamp(12px, 5vw, 70px);
            --section-px: clamp(10px, 3vw, 32px);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            overflow-x: hidden;
        }

        img { max-width: 100%; display: block; }
        button, input { font-family: inherit; }

        /* =============================================
           HEADER
        ============================================= */
        .header {
            width: 100%;
            background: var(--header-bg);
            border: 1px solid var(--border);
            border-radius: 0 0 24px 24px;
            padding: clamp(8px, 1.2vw, 12px) var(--header-px) clamp(10px, 1.4vw, 14px);
            box-shadow: 0 10px 40px rgba(0,0,0,.06);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: background .3s, box-shadow .3s, backdrop-filter .3s;
        }

        .header.scrolled {
            background: rgba(249, 246, 239, .82);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 6px 24px rgba(26,26,46,.10);
        }

        .top-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: clamp(11px, 1.3vw, 14px);
            color: #222;
            flex-wrap: wrap;
            gap: 8px;
        }

        .top-bar .phone {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            flex-shrink: 0;
        }

        .top-bar .phone i {
            color: var(--red);
            font-size: clamp(13px, 1.6vw, 18px);
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: clamp(8px, 1.4vw, 12px) 0;
        }

        .navbar {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 8px;
            min-height: 38px;
        }

        .navbar-location {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: clamp(10px, 1vw, 13px);
            font-weight: 600;
            color: var(--text-mid);
            min-width: 0;
            justify-self: start;
        }

        .navbar-location i {
            color: var(--red);
            font-size: clamp(12px, 1.3vw, 15px);
            flex-shrink: 0;
        }

        .navbar-location span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
            min-width: 0;
        }

        .navbar-location.is-loading span {
            color: var(--text-light);
            font-style: italic;
        }

        /* LOGO */
        .logo {
            cursor: pointer;
            transition: transform .25s;
            z-index: 1;
            justify-self: center;
        }

        .logo:hover { transform: scale(1.04); }

        .logo img {
            width: clamp(80px, 12vw, 150px);
            filter: drop-shadow(0 4px 12px rgba(255,213,74,.35));
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: clamp(6px, 1.2vw, 14px);
            align-items: center;
            justify-self: end;
        }

        .login-btn {
            background: white;
            border: 1.5px solid #e2bc58;
            color: #b07a13;
            padding: clamp(6px, 0.9vw, 11px) clamp(10px, 1.8vw, 22px);
            border-radius: 40px;
            font-size: clamp(10px, 1vw, 14px);
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .3s;
            white-space: nowrap;
        }

        .login-btn:hover { transform: translateY(-2px); }

        .cart-btn {
            background: var(--red);
            color: white;
            border: none;
            padding: clamp(6px, 0.9vw, 11px) clamp(10px, 1.8vw, 22px);
            border-radius: 40px;
            font-size: clamp(10px, 1vw, 14px);
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: clamp(4px, 0.8vw, 8px);
            box-shadow: 0 6px 16px rgba(215,25,32,.3);
            transition: .3s;
            white-space: nowrap;
        }

        .cart-btn:hover { transform: translateY(-2px); }

        .cart-badge {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #f04f4f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-info {
            background: var(--gold-light);
            border: 1.5px solid var(--gold);
            padding: 6px 12px;
            border-radius: var(--radius-pill);
            font-size: clamp(10px, 1vw, 14px);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text);
            white-space: nowrap;
        }

        .user-info i { color: var(--gold-dark); }

        .logout-btn {
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            margin-left: 4px;
            font-size: 15px;
            transition: color .2s;
        }

        .logout-btn:hover { color: var(--red); }

        /* =============================================
           HERO
        ============================================= */
        .hero {
            width: 100%;
            min-height: clamp(280px, 50vw, 650px);
            background: url('./image copy.png') center center / cover no-repeat;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(255,255,255,.75) 0%, rgba(255,255,255,.1) 60%);
        }

        .hero-content {
            position: relative;
            max-width: 1500px;
            margin: auto;
            display: flex;
            align-items: center;
            min-height: clamp(280px, 50vw, 650px);
            padding: clamp(20px, 5vw, 80px);
        }

        .hero-left { width: min(48%, 600px); }

        .hero-badge {
            display: inline-block;
            background: #fff5e8;
            color: var(--red);
            padding: clamp(7px, 1vw, 12px) clamp(14px, 2vw, 28px);
            border-radius: 30px;
            font-weight: 700;
            font-size: clamp(12px, 1.5vw, 22px);
            margin-bottom: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .hero-left h1 {
            font-size: clamp(34px, 7vw, 96px);
            line-height: 1;
            font-weight: 800;
            color: #111;
            margin-bottom: 16px;
        }

        .hero-left h1 span {
            display: block;
            color: var(--red);
        }

        .hero-left p {
            font-size: clamp(14px, 2vw, 28px);
            line-height: 1.7;
            color: #333;
            margin-bottom: 24px;
        }

        .hero-btn {
            border: none;
            background: var(--red);
            color: white;
            padding: clamp(12px, 1.5vw, 22px) clamp(22px, 4vw, 55px);
            border-radius: 18px;
            font-size: clamp(14px, 1.8vw, 26px);
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 10px 25px rgba(214,40,40,.35);
        }

        .hero-btn:hover { transform: translateY(-4px); }

        /* =============================================
           MAIN LAYOUT
        ============================================= */
        .main-layout {
            display: flex;
            gap: clamp(14px, 2vw, 28px);
            padding: clamp(16px, 3vw, 32px) var(--section-px);
            max-width: 1400px;
            margin: 0 auto;
        }

        /* =============================================
           SIDEBAR
        ============================================= */
        .sidebar {
            width: clamp(180px, 22vw, 270px);
            flex-shrink: 0;
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .sidebar-header {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-light);
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 0 4px;
            margin-bottom: 12px;
        }

        .category-list {
            list-style: none;
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 10px 8px;
            box-shadow: var(--shadow-card);
            border: 1px solid #F0EDE4;
            overflow: hidden;
        }

        .category-item { margin-bottom: 3px; }

        .category-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--text-mid);
            font-size: clamp(12px, 1.1vw, 15px);
            font-weight: 600;
            transition: all .22s ease;
            cursor: pointer;
        }

        .category-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--sky);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all .22s ease;
            flex-shrink: 0;
        }

        .category-link:hover {
            background: var(--gold-light);
            color: var(--text);
            transform: translateX(3px);
        }

        .category-link:hover .category-icon { background: var(--gold); }

        .category-link.active {
            background: linear-gradient(135deg, var(--gold-light), #FFF3CD);
            color: var(--text);
            font-weight: 800;
            border-left: 3px solid var(--gold-dark);
        }

        .category-link.active .category-icon {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
        }

        .category-count {
            margin-left: auto;
            font-size: 11px;
            font-weight: 700;
            background: #F0EDE4;
            color: var(--text-light);
            padding: 2px 8px;
            border-radius: 20px;
        }

        .category-link.active .category-count {
            background: rgba(249,168,37,.3);
            color: #8B6914;
        }

        /* =============================================
           MAIN CONTENT
        ============================================= */
        .main-content { flex: 1; min-width: 0; }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(20px, 3vw, 34px);
            font-weight: 800;
            color: var(--text);
            position: relative;
            line-height: 1.2;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, var(--gold-dark), var(--gold));
            border-radius: 4px;
        }

        .section-subtitle {
            font-size: 13px;
            color: var(--text-light);
            font-weight: 600;
        }

        /* =============================================
           PRODUCT GRID
        ============================================= */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 240px), 1fr));
            gap: clamp(12px, 2vw, 24px);
        }

        .product-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: all .32s cubic-bezier(.34,1.56,.64,1);
            border: 1.5px solid #F0EDE4;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: var(--gold);
        }

        .product-image-wrapper {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            background: linear-gradient(145deg, var(--sky), var(--sky-deep));
            position: relative;
        }

        .product-badge-hot {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            color: white;
            font-size: 10px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .product-card:hover .product-image { transform: scale(1.07); }

        .product-info {
            padding: clamp(12px, 1.5vw, 20px);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 700;
            color: var(--green-dark);
            background: #E8F5E9;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
            letter-spacing: .3px;
        }

        .product-title {
            font-size: clamp(13px, 1.2vw, 17px);
            font-weight: 800;
            margin-bottom: 6px;
            color: var(--text);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.3;
        }

        .product-desc {
            font-size: clamp(11px, 1vw, 13px);
            color: var(--text-light);
            margin-bottom: 12px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            flex-wrap: wrap;
            gap: 6px;
        }

        .product-price {
            font-size: clamp(16px, 1.8vw, 22px);
            font-weight: 900;
            color: var(--red);
            letter-spacing: -.5px;
        }

        .product-price-currency {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-light);
            margin-left: 2px;
        }

        .product-weight {
            font-size: 11px;
            color: var(--text-light);
            background: var(--sky);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 700;
        }

        .btn-add {
            width: 100%;
            margin-top: 12px;
            padding: clamp(9px, 1.2vw, 13px);
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            color: var(--text);
            border: none;
            border-radius: var(--radius-pill);
            font-size: clamp(12px, 1.1vw, 14px);
            font-weight: 800;
            cursor: pointer;
            transition: all .25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            box-shadow: 0 4px 14px rgba(255,213,74,.35);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(255,213,74,.5);
            background: linear-gradient(135deg, var(--gold-dark) 0%, #E65100 100%);
            color: white;
        }

        /* =============================================
           CART OVERLAY & PANEL
        ============================================= */
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26,26,46,.55);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: .3s;
            z-index: 200;
        }

        .cart-overlay.active { opacity: 1; visibility: visible; }

        .cart-panel {
            position: fixed;
            top: 0;
            right: -100%;
            width: min(460px, 100vw);
            height: 100vh;
            height: 100dvh;
            background: var(--white);
            box-shadow: -8px 0 48px rgba(26,26,46,.18);
            transition: right .38s cubic-bezier(.2,.9,.4,1.05);
            z-index: 201;
            display: flex;
            flex-direction: column;
        }

        .cart-panel.active { right: 0; }

        .cart-header-panel {
            padding: 20px 20px 18px;
            background: linear-gradient(135deg, var(--text) 0%, #2D2D4E 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-title {
            font-size: clamp(15px, 1.5vw, 20px);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-title-icon {
            width: 38px;
            height: 38px;
            background: var(--gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--text);
        }

        .cart-close-btn {
            background: rgba(255,255,255,.15);
            border: none;
            font-size: 17px;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: white;
            transition: background .2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-close-btn:hover { background: rgba(255,255,255,.25); }

        .cart-body {
            flex: 1;
            padding: 16px 20px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .cart-body::-webkit-scrollbar { width: 4px; }
        .cart-body::-webkit-scrollbar-track { background: var(--bg); }
        .cart-body::-webkit-scrollbar-thumb { background: #F0EDE4; border-radius: 4px; }

        .cart-empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .cart-empty-state .cart-empty-icon { font-size: 56px; margin-bottom: 14px; display: block; opacity: .4; }
        .cart-empty-state p { font-size: 15px; font-weight: 700; margin-bottom: 5px; color: var(--text-mid); }
        .cart-empty-state span { font-size: 13px; font-weight: 500; }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #F0EDE4;
            gap: 12px;
        }

        .cart-item-thumb {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--sky);
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cart-item-info { flex: 1; min-width: 0; }

        .cart-item-title {
            font-weight: 700;
            font-size: 13px;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-meta { font-size: 11px; color: var(--text-light); font-weight: 600; margin-top: 2px; }

        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--sky);
            border-radius: 30px;
            padding: 3px 8px;
        }

        .cart-qty-btn {
            background: white;
            border: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-weight: 800;
            cursor: pointer;
            font-size: 13px;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        .cart-qty-btn:hover { background: var(--gold); }

        .cart-item-qty {
            min-width: 18px;
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            color: var(--text);
        }

        .cart-item-remove {
            background: none;
            border: none;
            color: #FFCDD2;
            cursor: pointer;
            font-size: 13px;
            transition: color .2s;
            padding: 4px;
        }

        .cart-item-remove:hover { color: var(--red); }

        .cart-item-price {
            font-weight: 800;
            color: var(--red);
            min-width: 70px;
            text-align: right;
            font-size: 13px;
        }

        .cart-total-section {
            padding: 14px 20px;
            border-top: 2px solid #F0EDE4;
            background: var(--gold-light);
        }

        .cart-total-row { display: flex; justify-content: space-between; align-items: center; }
        .cart-total-label { font-size: 15px; font-weight: 700; color: var(--text-mid); }
        .cart-total-amount { font-size: 22px; font-weight: 900; color: var(--red); }

        .cart-contact {
            padding: 14px 20px 20px;
            background: var(--white);
            border-top: 1px solid #F0EDE4;
            padding-bottom: env(safe-area-inset-bottom, 20px);
        }

        .btn-telegram-order {
            width: 100%;
            padding: 15px;
            border-radius: var(--radius-pill);
            font-weight: 800;
            font-size: 15px;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, #0088cc, #0066a8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(0,136,204,.35);
            transition: all .25s ease;
        }

        .btn-telegram-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(0,136,204,.45);
        }

        .telegram-note {
            font-size: 12px;
            color: var(--text-light);
            text-align: center;
            margin-top: 8px;
            font-weight: 600;
        }

        /* =============================================
           LOGIN MODAL
        ============================================= */
        .login-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26,26,46,.65);
            backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            transition: .3s;
            z-index: 300;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .login-overlay.active { opacity: 1; visibility: visible; }

        .login-modal {
            background: white;
            border-radius: 28px;
            width: 100%;
            max-width: 420px;
            transform: scale(.93) translateY(20px);
            transition: .25s cubic-bezier(.34,1.56,.64,1);
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(26,26,46,.2);
            max-height: 90dvh;
            overflow-y: auto;
        }

        .login-overlay.active .login-modal { transform: scale(1) translateY(0); }

        .login-modal-header {
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            padding: 24px 24px 20px;
            text-align: center;
            position: relative;
        }

        .login-modal-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
        }

        .login-modal-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
        }

        .login-modal-header p {
            font-size: 13px;
            color: rgba(26,26,46,.6);
            margin-top: 4px;
            font-weight: 600;
        }

        .login-close-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(255,255,255,.5);
            border: none;
            font-size: 15px;
            cursor: pointer;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .2s;
            color: var(--text);
        }

        .login-close-btn:hover { background: rgba(255,255,255,.8); }

        .login-form { padding: 20px 24px 24px; }

        .field-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-light);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
            margin-top: 14px;
        }

        .field-label:first-child { margin-top: 0; }

        .user-field {
            width: 100%;
            padding: 13px 18px;
            border: 2px solid #F0EDE4;
            border-radius: var(--radius-pill);
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            background: var(--bg);
            transition: border-color .2s;
        }

        .user-field:focus {
            outline: none;
            border-color: var(--gold-dark);
            background: var(--gold-light);
        }

        .btn-sms {
            width: 100%;
            padding: 14px;
            border-radius: var(--radius-pill);
            font-weight: 800;
            margin-top: 18px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            background: linear-gradient(135deg, var(--red) 0%, var(--red-dark) 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(215,25,32,.35);
            transition: all .25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-sms:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(215,25,32,.45);
        }

        /* =============================================
           TOAST
        ============================================= */
        .toast-notify {
            position: fixed;
            bottom: max(24px, env(safe-area-inset-bottom));
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--text) 0%, #2D2D4E 100%);
            color: white;
            padding: 12px 24px;
            border-radius: var(--radius-pill);
            font-weight: 700;
            font-size: 13px;
            z-index: 9999;
            opacity: 0;
            transition: opacity .25s, transform .25s;
            pointer-events: none;
            text-align: center;
            max-width: min(90%, 360px);
            box-shadow: 0 8px 32px rgba(26,26,46,.25);
            border-left: 4px solid var(--gold);
            white-space: nowrap;
        }

        /* =============================================
           RESPONSIVE BREAKPOINTS
        ============================================= */

        /* Large desktop */
        @media (min-width: 1400px) {
            .main-layout { padding-left: 0; padding-right: 0; }
        }

        /* Laptops / small desktops */
        @media (max-width: 1200px) {
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }

        /* Tablets landscape */
        @media (max-width: 1024px) {
            .sidebar { width: clamp(160px, 24vw, 220px); }
            .hero-left { width: min(55%, 600px); }
        }

        /* Tablets */
        @media (max-width: 900px) {
            .hero-left { width: 70%; }
        }

        /* Tablets - layout switch to stacked */
        @media (max-width: 768px) {
            .header {
                border-radius: 0 0 24px 24px;
            }

            .main-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                position: static;
            }

            .category-list {
                display: flex;
                overflow-x: auto;
                padding: 8px;
                gap: 6px;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
            }

            .category-list::-webkit-scrollbar { display: none; }

            .category-item {
                flex-shrink: 0;
                margin-bottom: 0;
                scroll-snap-align: start;
            }

            .category-link {
                white-space: nowrap;
                padding: 10px 14px;
                border-radius: var(--radius-pill);
            }

            .category-link:hover { transform: none; }
            .category-link.active { border-left: none; border-bottom: 3px solid var(--gold-dark); }

            .sidebar-header { display: none; }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .hero-left {
                width: 100%;
                text-align: center;
            }

            .hero-content {
                justify-content: center;
                text-align: center;
            }

            .top-bar {
                justify-content: center;
                text-align: center;
            }
        }

        /* Mobile */
        @media (max-width: 560px) {
            .top-bar .phone { justify-content: center; }

            .navbar {
                grid-template-columns: auto 1fr auto;
                gap: 6px;
            }

            .navbar-location {
                font-size: 10px;
                max-width: 90px;
            }

            .navbar-location span { max-width: 70px; }

            .logo img { width: clamp(70px, 20vw, 110px); }

            .login-btn { display: none; }

            .actions {
                flex-direction: row;
                gap: 6px;
                flex-shrink: 0;
            }

            .cart-btn {
                padding: 8px 14px;
                gap: 5px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .product-info { padding: 12px; }

            .product-title { font-size: 13px; }

            .btn-add {
                font-size: 12px;
                padding: 10px;
                gap: 5px;
            }

            .hero::before {
                background: linear-gradient(180deg, rgba(255,255,255,.85) 0%, rgba(255,255,255,.4) 100%);
            }

            .hero-left h1 { font-size: 42px; }
            .hero-left p { font-size: 15px; }
        }

        /* Small mobile */
        @media (max-width: 380px) {
            .product-grid { grid-template-columns: 1fr; }

            .header { padding: 10px 10px 14px; }

            .logo img { width: 60px; }

            .navbar { gap: 4px; }

            .navbar-location { max-width: 70px; font-size: 9px; }
            .navbar-location span { max-width: 55px; }
            .navbar-location i { font-size: 11px; }

            .cart-btn .cart-btn-label { display: none; }

            .cart-panel {
                width: 100vw;
                border-radius: 0;
            }

            .user-info span:not(.logout-btn) { display: none; }
            .user-info { padding: 8px 12px; }
        }

        /* Tall portrait (iPhone SE etc) */
        @media (max-height: 600px) and (max-width: 768px) {
            .hero { min-height: 240px; }
            .hero-content { min-height: 240px; }
        }

        /* Focus-visible */
        button:focus-visible, input:focus-visible, a:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 2px;
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="header" id="siteHeader">
        <div class="top-bar">
            <div class="phone">
                <i class="fa-solid fa-phone"></i>
                +998 78 113 44 77
            </div>
        </div>
        <div class="divider"></div>
        <div class="navbar">
            <div class="navbar-location" id="userLocationDisplay">
                <i class="fa-solid fa-location-dot"></i>
                <span id="userLocationText">Joylashuv aniqlanmoqda...</span>
            </div>

            <div class="logo" onclick="location.reload();">
                <img src="./image.png" alt="Chempion Somsa"
                     onerror="this.src='https://placehold.co/240x90?text=SOMSA'">
            </div>

            <div class="actions">
                <div id="userInfoDisplay" class="user-info" style="display:none;">
                    <i class="fas fa-user-circle"></i>
                    <span id="userNameDisplay"></span>
                    <button class="logout-btn" onclick="logout()" title="Chiqish">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </div>
                <button class="login-btn" id="loginBtn" onclick="openLoginModal()">
                    <i class="fa-regular fa-user"></i>
                    Kirish
                </button>
                <button class="cart-btn" onclick="openCartModal()">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-btn-label">Savat</span>
                    <span class="cart-badge" id="cartCounter">0</span>
                </button>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-left">
                <span class="hero-badge">HAQIQIY TA'M</span>
                <h1>CHEMPION <span>SOMSA</span></h1>
                <p>Tandirda pishirilgan, yangi va issiq somsalar — har bir bite'da chinakam lazzat!</p>
                <button class="hero-btn"
                    onclick="document.querySelector('.main-layout').scrollIntoView({behavior:'smooth'})">
                    🍽 Buyurtma berish
                </button>
            </div>
        </div>
    </section>

    <!-- MAIN LAYOUT -->
    <div class="main-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">Kategoriyalar</div>
            <ul class="category-list" id="categoryList">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $index => $category): ?>
                        <li class="category-item">
                            <a class="category-link <?php echo $index === 0 ? 'active' : ''; ?>"
                               onclick="selectCategory(this, <?php echo $category['id']; ?>)">
                                <div class="category-icon"><i class="fas fa-tag"></i></div>
                                <span><?php echo htmlspecialchars($category['name']); ?></span>
                                <span class="category-count">–</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="category-item">
                        <a class="category-link active" onclick="selectCategory(this, 0)">
                            <div class="category-icon"><i class="fas fa-th-large"></i></div>
                            <span>Barcha mahsulotlar</span>
                            <span class="category-count">–</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="section-header">
                <div>
                    <h1 class="section-title" id="sectionTitle">Barcha mahsulotlar</h1>
                </div>
                <div class="section-subtitle" id="productCount"></div>
            </div>
            <div class="product-grid" id="productGrid"></div>
            <div id="loadingTrigger" style="height:30px;margin:30px 0;"></div>
        </main>
    </div>

    <!-- CART -->
    <div class="cart-overlay" id="cartOverlay" onclick="closeCartModal()"></div>
    <div class="cart-panel" id="cartPanel">
        <div class="cart-header-panel">
            <h2 class="cart-title">
                <div class="cart-title-icon"><i class="fas fa-shopping-bag"></i></div>
                Mening savatim
            </h2>
            <button class="cart-close-btn" onclick="closeCartModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-body" id="cartBody">
            <div class="cart-empty-state">
                <span class="cart-empty-icon">🛒</span>
                <p>Savat bo'sh</p>
                <span>Mazali taomlar qo'shing!</span>
            </div>
        </div>
        <div class="cart-total-section">
            <div class="cart-total-row">
                <span class="cart-total-label">Jami:</span>
                <span class="cart-total-amount" id="cartTotal">0 so'm</span>
            </div>
        </div>
        <div class="cart-contact">
            <button class="btn-telegram-order" onclick="sendOrderToTelegram()">
                <i class="fab fa-telegram-plane" style="font-size:18px;"></i>
                Telegram orqali buyurtma
            </button>
            <p class="telegram-note">Buyurtma @abdullayevmansurbek ga yuboriladi</p>
        </div>
    </div>

    <!-- LOGIN MODAL -->
    <div class="login-overlay" id="loginOverlay" onclick="closeLoginModal(event)">
        <div class="login-modal" onclick="event.stopPropagation()">
            <div class="login-modal-header">
                <button class="login-close-btn" onclick="closeLoginModal()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="login-modal-icon">🥟</div>
                <h3>Xush kelibsiz!</h3>
                <p>Ism, familiya va telefon raqamingizni kiriting</p>
            </div>
            <div class="login-form">
                <div class="field-label">Ism</div>
                <input type="text" class="user-field" id="loginFirstName" placeholder="Ismingiz">
                <div class="field-label">Familiya</div>
                <input type="text" class="user-field" id="loginLastName" placeholder="Familiyangiz">
                <div class="field-label">Telefon raqam</div>
                <input type="tel" class="user-field" id="loginPhone" placeholder="+998 __ ___ __ __" inputmode="tel">
                <button class="btn-sms" onclick="loginUser()">
                    <i class="fas fa-sign-in-alt"></i> Kirish va buyurtma berish
                </button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        const productsFromDB = <?php echo $products_json; ?>;

        let currentUser = null;
        let currentUserId = null;
        let userLocation = null;
        let currentCategoryId = 0;
        let allProducts = [];
        let cart = [];
        let visibleCount = 6;
        let isLoading = false;

        // ===== NAVBAR LOCATION DISPLAY =====
        function setNavbarLocation(text, loading = false) {
            const wrap = document.getElementById('userLocationDisplay');
            const span = document.getElementById('userLocationText');
            if (!wrap || !span) return;
            span.innerText = text;
            wrap.classList.toggle('is-loading', loading);
        }

        function shortenAddress(address) {
            if (!address) return '';
            const parts = address.split(',').map(p => p.trim());
            // Compact display: first 2 meaningful parts
            return parts.slice(0, 2).join(', ');
        }

        function initNavbarLocation() {
            const stored = localStorage.getItem('djigar_user_location');
            if (stored) {
                try {
                    const loc = JSON.parse(stored);
                    if (loc.address) {
                        setNavbarLocation(shortenAddress(loc.address));
                        return;
                    }
                } catch (e) {}
            }
            if (!navigator.geolocation) { setNavbarLocation('Toshkent'); return; }
            setNavbarLocation('Joylashuv aniqlanmoqda...', true);
            getAccurateLocation()
                .then(loc => {
                    if (loc?.address) setNavbarLocation(shortenAddress(loc.address));
                    else setNavbarLocation('Toshkent');
                })
                .catch(() => setNavbarLocation('Toshkent'));
        }

        // ===== HEADER SCROLL EFFECT =====
        function setupHeaderScroll() {
            const header = document.getElementById('siteHeader');
            if (!header) return;
            const onScroll = () => {
                if (window.scrollY > 10) header.classList.add('scrolled');
                else header.classList.remove('scrolled');
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        // ===== GEOLOCATION =====
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function getAccurateLocation() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) { reject(new Error("Geolocation qo'llab-quvvatlanmaydi")); return; }
                const stored = localStorage.getItem('djigar_user_location');
                if (stored) {
                    try {
                        const loc = JSON.parse(stored);
                        if (loc.timestamp && (Date.now() - loc.timestamp) < 1800000 && loc.lat && loc.lng && !isNaN(loc.lat) && !isNaN(loc.lng)) {
                            userLocation = { lat: loc.lat, lng: loc.lng };
                            resolve({ lat: loc.lat, lng: loc.lng, address: loc.address });
                            return;
                        }
                    } catch (e) {}
                }
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        if (!lat || !lng || isNaN(lat) || isNaN(lng)) { reject(new Error("Noto'g'ri koordinatalar")); return; }
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18`)
                            .then(r => r.json())
                            .then(data => {
                                const address = data.display_name || `${lat}, ${lng}`;
                                localStorage.setItem('djigar_user_location', JSON.stringify({ lat, lng, address, timestamp: Date.now() }));
                                userLocation = { lat, lng };
                                resolve({ lat, lng, address });
                            })
                            .catch(() => {
                                const address = `${lat}, ${lng}`;
                                localStorage.setItem('djigar_user_location', JSON.stringify({ lat, lng, address, timestamp: Date.now() }));
                                userLocation = { lat, lng };
                                resolve({ lat, lng, address });
                            });
                    },
                    (error) => {
                        const msgs = { 1: 'Geolokatsiyaga ruxsat bering', 2: 'GPS ni yoqing', 3: 'Vaqt tugadi, qayta urinib ko\'ring' };
                        reject(new Error(msgs[error.code] || 'Joylashuv aniqlanmadi'));
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
        }

        // ===== LOGIN =====
        async function loginUser() {
            const firstName = document.getElementById('loginFirstName').value.trim();
            const lastName = document.getElementById('loginLastName').value.trim();
            const phone = document.getElementById('loginPhone').value.trim();
            if (!firstName || !lastName || !phone) { showToast("Barcha maydonlarni to'ldiring!"); return; }
            if (phone.length < 12) { showToast("Telefon raqamni to'g'ri kiriting!"); return; }
            showToast('Tekshirilmoqda...');
            try {
                const r1 = await fetch('check_user.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: `phone=${encodeURIComponent(phone)}` });
                const res1 = await r1.json();
                if (!res1.exists) { showToast("Raqam ro'yxatdan o'tmagan!"); return; }
                const r2 = await fetch('save_user.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: `name=${encodeURIComponent(firstName)}&surname=${encodeURIComponent(lastName)}&phone=${encodeURIComponent(phone)}` });
                const res2 = await r2.json();
                if (res2.success) {
                    currentUser = { firstName, lastName, phone, id: res2.user_id };
                    currentUserId = res2.user_id;
                    localStorage.setItem('djigar_user', JSON.stringify(currentUser));
                    localStorage.setItem('djigar_user_id', currentUserId);
                    updateUserUI();
                    closeLoginModal();
                    showToast(`✓ Xush kelibsiz, ${firstName}!`);
                } else {
                    showToast(res2.message || 'Kirishda xatolik');
                }
            } catch (e) {
                console.error(e);
                showToast('Server bilan aloqa xatosi');
            }
        }

        function loadUser() {
            const saved = localStorage.getItem('djigar_user');
            if (saved) { try { currentUser = JSON.parse(saved); currentUserId = localStorage.getItem('djigar_user_id'); updateUserUI(); } catch (e) {} }
        }

        function updateUserUI() {
            if (currentUser) {
                document.getElementById('userInfoDisplay').style.display = 'flex';
                document.getElementById('loginBtn').style.display = 'none';
                document.getElementById('userNameDisplay').innerText = currentUser.firstName;
            } else {
                document.getElementById('userInfoDisplay').style.display = 'none';
                document.getElementById('loginBtn').style.display = 'inline-flex';
            }
        }

        function logout() {
            currentUser = null; currentUserId = null;
            localStorage.removeItem('djigar_user');
            localStorage.removeItem('djigar_user_id');
            updateUserUI();
            showToast('Hisobdan chiqildi');
        }

        // ===== TELEGRAM ORDER =====
        async function sendOrderToTelegram() {
            if (!currentUser) { showToast('Avval kiring!'); openLoginModal(); return; }
            if (cart.length === 0) { showToast("Savat bo'sh!"); return; }
            showToast('Joylashuv aniqlanmoqda...');
            let location;
            try { location = await getAccurateLocation(); } catch (error) { showToast(error.message); return; }
            if (!location?.lat || !location?.lng || isNaN(location.lat)) { showToast('Joylashuvni aniqlab bo\'lmadi.'); return; }
            userLocation = { lat: location.lat, lng: location.lng };
            const totalSum = cart.reduce((s, i) => s + i.price * i.quantity, 0);
            let itemsText = cart.map(i => `• ${i.name} x${i.quantity} = ${(i.price * i.quantity).toLocaleString()} so'm`).join('\n');
            const googleMapsLink = `https://www.google.com/maps/dir/?api=1&destination=${location.lat},${location.lng}&travelmode=driving`;
            const message = `🥟 YANGI BUYURTMA CHEMPION SOMSA 🥟\n\n👤 Mijoz: ${currentUser.firstName} ${currentUser.lastName}\n📞 Telefon: ${currentUser.phone}\n📍 Manzil: ${location.address}\n📍 Koordinatlar: ${location.lat}, ${location.lng}\n\n🗺️ Yo'nalma:\n${googleMapsLink}\n\n📋 BUYURTMA:\n${itemsText}\n\n💰 JAMI: ${totalSum.toLocaleString()} so'm\n\n⏰ Vaqt: ${new Date().toLocaleString()}`;
            window.open(`https://t.me/abdullayevmansurbek?text=${encodeURIComponent(message)}`, '_blank');
            showToast('✓ Buyurtma yuborildi!');
        }

        // ===== PRODUCTS =====
        function formatProducts() {
            return productsFromDB.map(p => ({
                id: p.id,
                name: p.name,
                desc: p.description || 'Chempion Somsadan mazali taom',
                price: parseFloat(p.price),
                weight: 'porsiya',
                image: p.image ? `./admin/products/uploads/${p.image}` : 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=400&h=300&fit=crop',
                category_id: p.category_id,
                category_name: p.category_name || ''
            }));
        }

        function filterProductsByCategory(categoryId) {
            return categoryId === 0 ? formatProducts() : formatProducts().filter(p => p.category_id == categoryId);
        }

        function selectCategory(element, categoryId) {
            document.querySelectorAll('.category-link').forEach(l => l.classList.remove('active'));
            element.classList.add('active');
            currentCategoryId = categoryId;
            const categoryName = element.querySelector('span')?.innerText || element.innerText.trim();
            document.getElementById('sectionTitle').innerText = categoryName;
            allProducts = filterProductsByCategory(categoryId);
            visibleCount = 6;
            renderProducts();
            showToast(`📂 ${categoryName}`);
            // Scroll into view on mobile
            if (window.innerWidth < 768) {
                element.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }

        // ===== CART =====
        function loadCart() {
            const saved = localStorage.getItem('djigar_cart');
            if (saved) { try { cart = JSON.parse(saved); } catch (e) {} }
            updateCartUI();
        }

        function saveCart() { localStorage.setItem('djigar_cart', JSON.stringify(cart)); }

        function updateCartUI() {
            document.getElementById('cartCounter').innerText = cart.reduce((s, i) => s + i.quantity, 0);
            document.getElementById('cartTotal').innerText = cart.reduce((s, i) => s + i.price * i.quantity, 0).toLocaleString() + " so'm";
            renderCartBody();
            saveCart();
        }

        function renderCartBody() {
            const cartBody = document.getElementById('cartBody');
            if (cart.length === 0) {
                cartBody.innerHTML = `<div class="cart-empty-state"><span class="cart-empty-icon">🛒</span><p>Savat bo'sh</p><span>Mazali taomlar qo'shing!</span></div>`;
                return;
            }
            cartBody.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div class="cart-item-thumb">🥟</div>
                    <div class="cart-item-info">
                        <div class="cart-item-title">${escapeHtml(item.name)}</div>
                        <div class="cart-item-meta">${item.weight} • ${item.price.toLocaleString()} so'm</div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="cart-qty-btn" onclick="changeQuantity(${item.id}, -1)">−</button>
                        <span class="cart-item-qty">${item.quantity}</span>
                        <button class="cart-qty-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                    </div>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})"><i class="fas fa-trash-alt"></i></button>
                    <div class="cart-item-price">${(item.price * item.quantity).toLocaleString()} so'm</div>
                </div>`).join('');
        }

        function changeQuantity(id, delta) {
            const idx = cart.findIndex(i => i.id === id);
            if (idx === -1) return;
            const newQty = cart[idx].quantity + delta;
            if (newQty <= 0) cart.splice(idx, 1);
            else cart[idx].quantity = newQty;
            updateCartUI();
        }

        function removeFromCart(id) { cart = cart.filter(i => i.id !== id); updateCartUI(); }

        function addToCart(productId) {
            if (!currentUser) { showToast('Avval kiring!'); openLoginModal(); return; }
            const product = allProducts.find(p => p.id == productId);
            if (!product) return;
            const existing = cart.find(i => i.id == productId);
            if (existing) existing.quantity++;
            else cart.push({ ...product, quantity: 1 });
            updateCartUI();
            showToast(`✓ ${product.name} savatga qo'shildi`);
        }

        // ===== TOAST =====
        function showToast(msg) {
            let t = document.getElementById('toastMsg');
            if (!t) {
                t = document.createElement('div');
                t.id = 'toastMsg';
                t.className = 'toast-notify';
                document.body.appendChild(t);
            }
            t.innerText = msg;
            t.style.opacity = '1';
            t.style.transform = 'translateX(-50%) translateY(0)';
            clearTimeout(t._timer);
            t._timer = setTimeout(() => {
                t.style.opacity = '0';
                t.style.transform = 'translateX(-50%) translateY(10px)';
            }, 2200);
        }

        // ===== RENDER PRODUCTS =====
        function renderProducts() {
            const grid = document.getElementById('productGrid');
            const productsToShow = allProducts.slice(0, visibleCount);
            const countEl = document.getElementById('productCount');
            if (countEl) countEl.innerText = allProducts.length > 0 ? `${allProducts.length} ta mahsulot` : '';
            if (productsToShow.length === 0) {
                grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--text-light);">
                    <div style="font-size:56px;margin-bottom:16px;">🥟</div>
                    <p style="font-size:17px;font-weight:700;color:var(--text-mid);">Bu kategoriyada mahsulot yo'q</p></div>`;
                return;
            }
            grid.innerHTML = productsToShow.map(p => `
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <div class="product-badge-hot">Mashhur</div>
                        <img src="${p.image}" class="product-image" alt="${escapeHtml(p.name)}" loading="lazy"
                             onerror="this.src='https://placehold.co/400x300/E3F2FD/4A4A6A?text=🥟'">
                    </div>
                    <div class="product-info">
                        ${p.category_name ? `<div class="product-category-tag"><i class="fas fa-leaf"></i> ${escapeHtml(p.category_name)}</div>` : ''}
                        <h3 class="product-title">${escapeHtml(p.name)}</h3>
                        <p class="product-desc">${escapeHtml(p.desc)}</p>
                        <div class="product-meta">
                            <span class="product-price">${p.price.toLocaleString()}<span class="product-price-currency"> so'm</span></span>
                            <span class="product-weight">${p.weight}</span>
                        </div>
                        <button class="btn-add" onclick="addToCart(${p.id})">
                            <i class="fas fa-plus-circle"></i> Savatga qo'shish
                        </button>
                    </div>
                </div>`).join('');
            updateCategoryCounts();
        }

        function updateCategoryCounts() {
            const allFormatted = formatProducts();
            document.querySelectorAll('.category-link').forEach(link => {
                const countEl = link.querySelector('.category-count');
                if (!countEl) return;
                const onclick = link.getAttribute('onclick') || '';
                const match = onclick.match(/selectCategory\(this,\s*(\d+)\)/);
                if (match) {
                    const catId = parseInt(match[1]);
                    countEl.innerText = catId === 0 ? allFormatted.length : allFormatted.filter(p => p.category_id == catId).length;
                }
            });
        }

        function loadMoreProducts() {
            if (isLoading || visibleCount >= allProducts.length) return;
            isLoading = true;
            setTimeout(() => {
                visibleCount = Math.min(visibleCount + 3, allProducts.length);
                renderProducts();
                isLoading = false;
            }, 300);
        }

        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) loadMoreProducts(); });
        }, { threshold: 0.1 });

        function setupInfiniteScroll() {
            const trigger = document.getElementById('loadingTrigger');
            if (trigger) scrollObserver.observe(trigger);
        }

        // ===== MODAL CONTROLS =====
        function openCartModal() {
            document.getElementById('cartOverlay').classList.add('active');
            document.getElementById('cartPanel').classList.add('active');
            document.body.style.overflow = 'hidden';
            renderCartBody();
        }

        function closeCartModal() {
            document.getElementById('cartOverlay').classList.remove('active');
            document.getElementById('cartPanel').classList.remove('active');
            document.body.style.overflow = '';
        }

        function openLoginModal() {
            document.getElementById('loginOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLoginModal(e) {
            if (!e || e.target.id === 'loginOverlay' || e.target?.closest?.('.login-close-btn')) {
                document.getElementById('loginOverlay').classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function setupPhoneMasks() {
            document.querySelectorAll('input[type="tel"]').forEach(inp => {
                inp.addEventListener('focus', function () { if (!this.value) this.value = '+998 '; });
                inp.addEventListener('input', function (e) {
                    let v = e.target.value.replace(/\D/g, '');
                    if (v.startsWith('998')) v = v.substring(3);
                    let f = '+998';
                    if (v.length > 0) f += ' ' + v.substring(0, 2);
                    if (v.length > 2) f += ' ' + v.substring(2, 5);
                    if (v.length > 5) f += ' ' + v.substring(5, 7);
                    if (v.length > 7) f += ' ' + v.substring(7, 9);
                    e.target.value = f;
                });
            });
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') { closeCartModal(); closeLoginModal(); }
        });

        // ===== INIT =====
        allProducts = formatProducts();
        renderProducts();
        loadCart();
        loadUser();
        setupPhoneMasks();
        setupInfiniteScroll();
        initNavbarLocation();
        setupHeaderScroll();
    </script>
</body>
</html>