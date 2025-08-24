<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Department - Anurag Engineering College</title>
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
        }

        .section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #1a237e;
            font-weight: 700;
        }

        h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #1a237e;
        }

        h4 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #1a237e;
        }

        /* Resource Hub Styles */
        .resource-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .resource-category {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #4CAF50;
        }

        .resource-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .resource-category.hidden {
            display: none;
        }

        .resource-icon {
            font-size: 3rem;
            color: #4CAF50;
            margin-bottom: 1rem;
        }

        .resource-list {
            margin-top: 1rem;
        }

        .resource-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem;
            margin-bottom: 0.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .resource-item:hover {
            background: #e8f5e8;
            transform: translateX(5px);
        }

        .download-section {
            background: linear-gradient(135deg, #1a237e, #3f51b5);
            color: white;
            padding: 3rem;
            border-radius: 15px;
            margin-top: 3rem;
            text-align: center;
        }

        .download-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .download-item {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .download-item:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }

        .search-bar {
            margin: 2rem 0;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 1.2rem;
        }

        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.8rem 2rem;
            border: 2px solid #4CAF50;
            background: transparent;
            color: #4CAF50;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: #4CAF50;
            color: white;
        }

        .btn-action {
            background: #4CAF50;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background: #45a049;
            transform: translateY(-1px);
        }

        .btn-download {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            border: none;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .admin-panel {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .admin-tab {
            background: #1a237e;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .admin-tab:hover {
            background: #3f51b5;
            transform: translateY(-2px);
        }

        .admin-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #000;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: center;
            border: 1px solid #c3e6cb;
        }

        .footer {
            background: #1a237e;
            color: white;
            text-align: center;
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section {
                padding: 2rem 1rem;
            }
            
            .resource-categories {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .download-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .filter-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            h2 {
                font-size: 2rem;
            }
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(26, 35, 126, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 2rem;
            transition: all 0.3s ease;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            color: #fff;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #4CAF50;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .auth-btn {
            padding: 0.5rem 1rem;
            border: 2px solid #4CAF50;
            background: transparent;
            color: #4CAF50;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-btn:hover {
            background: #4CAF50;
            color: white;
        }

        .auth-btn.admin {
            border-color: #ff9800;
            color: #ff9800;
        }

        .auth-btn.admin:hover {
            background: #ff9800;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 3px;
            background: #fff;
            margin: 3px 0;
            transition: 0.3s;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(135deg, #1a237e 0%, #3f51b5 50%, #4CAF50 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="white" opacity="0.1"/><circle cx="80" cy="80" r="1" fill="white" opacity="0.1"/><circle cx="40" cy="60" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            padding: 12px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }

        .section {
            padding: 80px 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #1a237e;
            position: relative;
        }

        .section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #4CAF50, #1a237e);
            border-radius: 2px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #1a237e;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .faculty-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .faculty-card {
            text-align: center;
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .faculty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .faculty-card.hod {
            background: linear-gradient(135deg, #1a237e, #3f51b5);
            color: white;
            border: 3px solid #4CAF50;
        }

        .faculty-card.hod h3 {
            color: #4CAF50;
        }

        .faculty-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a237e, #4CAF50);
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
        }

        .faculty-card.hod .faculty-avatar {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            border: 3px solid white;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #1a237e, #3f51b5);
            color: white;
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: scale(1.05);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .access-denied {
            background: #ffebee;
            color: #d32f2f;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: center;
            border-left: 4px solid #d32f2f;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #000;
        }

        .upload-area {
            border: 2px dashed #4CAF50;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            margin: 1rem 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .upload-area:hover {
            background-color: #f9f9f9;
            border-color: #1a237e;
        }

        .upload-area.dragover {
            background-color: #e8f5e8;
            border-color: #4CAF50;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1a237e;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .btn {
            background: #4CAF50;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #1a237e;
        }

        .btn-secondary:hover {
            background: #1565C0;
        }

        .table-container {
            overflow-x: auto;
            margin: 2rem 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #1a237e;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .announcement-item {
            background: white;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            border-left: 4px solid #4CAF50;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .announcement-item:hover {
            transform: translateX(5px);
        }

        .announcement-date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .footer {
            background: #1a237e;
            color: white;
            text-align: center;
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #4CAF50;
        }

        /* User Login/Register Styles */
        .auth-modal {
            display: none;
            position: fixed;
            z-index: 4000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            justify-content: center;
            align-items: center;
        }

        .auth-form {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            width: 90%;
            max-width: 450px;
            text-align: center;
            position: relative;
        }

        .auth-form h2 {
            color: #1a237e;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            background: #f5f5f5;
        }

        .auth-tab {
            flex: 1;
            padding: 1rem;
            background: #f5f5f5;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #666;
        }

        .auth-tab.active {
            background: #4CAF50;
            color: white;
        }

        .auth-content {
            display: none;
        }

        .auth-content.active {
            display: block;
        }

        .error-message {
            color: #f44336;
            margin-top: 1rem;
            display: none;
            padding: 0.5rem;
            background: #ffebee;
            border-radius: 5px;
        }

        .success-message {
            background: #4CAF50;
            color: white;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            display: none;
        }

        .welcome-message {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: none;
        }

        .user-profile {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .logout-btn {
            background: #f44336;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #d32f2f;
        }

        .admin-panel {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #f5f5f5;
            z-index: 3000;
            overflow-y: auto;
        }

        .admin-header {
            background: #1a237e;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .admin-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .admin-tabs {
            display: flex;
            background: white;
            border-radius: 10px;
            margin-bottom: 2rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .admin-tab {
            flex: 1;
            padding: 1rem 2rem;
            background: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #666;
        }

        .admin-tab.active {
            background: #4CAF50;
            color: white;
        }

        .admin-section {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .admin-section.active {
            display: block;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .floating-action {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: #4CAF50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #4CAF50, #1a237e);
            z-index: 9999;
            transition: width 0.3s ease;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .mobile-menu {
                display: flex;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .section {
                padding: 60px 1rem;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .auth-form {
                margin: 2rem 1rem;
                padding: 2rem;
            }

            .faculty-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="scroll-indicator"></div>
    
    <nav class="navbar">
        <div class="nav-content">
            <a href="#home" class="logo">AEC - IT Department</a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#faculty">Faculty</a></li>
                <li><a href="#academics">Academics</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#attendance">Attendance</a></li>
                <li><a href="#announcements">Announcements</a></li>
            </ul>
            <div class="auth-buttons" id="authButtons">
                <a href="#" onclick="showUserAuth()" class="auth-btn">Student Login</a>
                <a href="#" onclick="showAdminLogin()" class="auth-btn admin">Admin</a>
            </div>
            <div class="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="hero-content">
            <div class="welcome-message" id="welcomeMessage">
                <h3>Welcome back, <span id="userName"></span>!</h3>
                <p>Access your academic dashboard below</p>
            </div>
            <h1>Information Technology Department</h1>
            <p>Anurag Engineering College</p>
            <p>Shaping Tomorrow's Technology Leaders</p>
            <a href="#about" class="cta-button">Explore Our Department</a>
        </div>
    </section>

    <section id="about" class="section">
        <h2>About Our Department</h2>
        <div class="cards">
            <div class="card">
                <h3>Vision</h3>
                <p>To be a center of excellence in Information Technology education, research, and innovation, producing globally competent professionals who contribute to society's technological advancement.</p>
            </div>
            <div class="card">
                <h3>Mission</h3>
                <p>To provide quality education in Information Technology, foster research and innovation, and develop ethical professionals equipped with cutting-edge skills to meet industry demands.</p>
            </div>
            <div class="card">
                <h3>Academic Excellence</h3>
                <p>Our curriculum is designed to meet industry standards with hands-on learning, practical projects, and exposure to emerging technologies like AI, ML, and Cloud Computing.</p>
            </div>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">200+</div>
                <div>Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <div>Experienced Faculty</div>
            </div>
        </div>
    </section>

    <section id="faculty" class="section">
        <h2>Our Faculty</h2>
        <div class="faculty-grid">
            <!-- HOD Card - Special Design -->
            <div class="faculty-card hod">
                <div class="faculty-avatar">HOD</div>
                <h3>Mr.K.vijay kumar</h3>
                <p><strong>Head of Department</strong></p>
                <p>Ph.D. in Computer Science, 20+ years experience</p>
                <p>Specialization: Machine Learning, SQL,OS</p>
            </div>
            
            <!-- Other Faculty Members -->
            
            
            <div class="faculty-card">
                <div class="faculty-avatar">RV</div>
                <h3>Dr. V.M.</br>subramanyam</h3>
                <p><strong>Associate Professor</strong></p>
                <p>Ph.D. in Computer Applications</p>
                <p>Specialization: Data Mining, Analytics</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">SK</div>
                <h3>mr. shilpa</h3>
                <p><strong>Assistant Professor</strong></p>
                <p>M.Tech, 6+ years experience</p>
                <p>Specialization: Cloud Computing, IoT</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">VT</div>
                <h3>mrs. Vijay laxmi</h3>
                <p><strong>Professor</strong></p>
                <p>Ph.D. in Computer Science</p>
                <p>Specialization: Computer Networks, Distributed Systems</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">MR</div>
                <h3>mrs.rajyalaxmi</h3>
                <p><strong>Assistant Professor</strong></p>
                <p>M.Tech, 7+ years experience</p>
                <p>Specialization: Digital Image Processing</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">AS</div>
                <h3>mrs.k anusha</h3>
                <p><strong>Associate Professor</strong></p>
                <p>Ph.D. in Information Technology</p>
                <p>Specialization: Artificial Intelligence, Expert Systems</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">NK</div>
                <h3>Prof.Govinda raju</h3>
                <p><strong>Assistant Professor</strong></p>
                <p>M.Tech, 5+ years experience</p>
                <p>Specialization: Human-Computer Interaction</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">DP</div>
                <h3>mr.md. Raziuddin</h3>
                <p><strong>Associate Professor</strong></p>
                <p>Ph.D. in Computer Engineering</p>
                <p>Specialization: Blockchain Technology, Cryptography</p>
            </div>
            <div class="faculty-card">
                <div class="faculty-avatar">SJ</div>
                <h3>mrs. v.sujitha</h3>
                <p><strong>Assistant Professor</strong></p>
                <p>M.Tech, 4+ years experience</p>
                <p>Specialization: Machine Learning, Natural Language Processing</p>
            </div>
        </div>
    </section>

    <section id="academics" class="section">
        <h2>Academic Programs & Facilities</h2>
        <div class="cards">
            <div class="card">
                <h3>B.Tech in Information Technology</h3>
                <p>4-year undergraduate program covering all aspects of IT including programming, databases, networks, and emerging technologies.</p>
                <button class="btn" onclick="checkLoginAndShowAttendance()">View My Attendance</button>
            </div>
            <div class="card">
                <h3>Academic Performance</h3>
                <p>Check your mid-semester marks, semester grades, and overall academic performance analytics.</p>
                <button class="btn" onclick="checkLoginAndShowMarks()">View Mid Marks</button>
            </div>
            <div class="card">
                <h3>State-of-the-Art Labs</h3>
                <p>Advanced computer labs with latest hardware and software, networking lab, cybersecurity lab, and project development centers.</p>
            </div>
            <div class="card">
                <h3>Research & Development</h3>
                <p>Active research programs in emerging technologies with opportunities for undergraduate research projects and publications.</p>
            </div>
        </div>
    </section>

    
    <section id="attendance" class="section">
        <h2>Attendance Management</h2>
        <div class="card">
            <h3>Student Attendance Records</h3>
            <p>View your attendance records, subject-wise attendance percentage, and monthly attendance summary.</p>
            <button class="btn" onclick="checkLoginAndShowAttendance()">Check My Attendance</button>
        </div>
    </section>

    <section id="announcements" class="section">
        <h2>Department Announcements</h2>
        <div class="card">
            <div id="announcementsList">
                <div class="announcement-item">
                    <div class="announcement-date">July 28, 2025</div>
                    <h3>Mid-Semester Examinations</h3>
                    <p>Mid-semester examinations for all IT department courses will commence from August 1st, 2025. Students are advised to prepare accordingly.</p>
                </div>
                <div class="announcement-item">
                    <div class="announcement-date">July 25, 2025</div>
                    <h3>Guest Lecture on AI & Machine Learning</h3>
                    <p>Distinguished guest speaker from Google will deliver a lecture on "Future of AI in Industry" on July 30th, 2025 at 2:00 PM in the main auditorium.</p>
                </div>
                <div class="announcement-item">
                    <div class="announcement-date">July 20, 2025</div>
                    <h3>Project Submission Deadline</h3>
                    <p>Final year project submissions deadline is extended to August 5th, 2025. Students must submit both hard copy and digital version.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <h2>Contact Us</h2>
        <div class="cards">
            <div class="card">
                <h3>Department Office</h3>
                <p><strong>Address:</strong><br>
                Information Technology Department<br>
                Anurag Engineering College<br>
                Venkatapur, Ghatkesar<br>
                Hyderabad, Telangana - 501301</p>
            </div>
            <div class="card">
                <h3>Contact Information</h3>
                <p><strong>Email:</strong> it.dept@anurag.edu.in<br>
                <strong>Phone:</strong> +91-40-1234-5678<br>
                <strong>Fax:</strong> +91-40-1234-5679<br>
                <strong>Office Hours:</strong> 9:00 AM - 5:00 PM (Mon-Fri)</p>
            </div>
            <div class="card">
                <h3>Head of Department</h3>
                <p><strong>Dr. Rajesh Kumar</strong><br>
                <strong>Email:</strong> hod.it@anurag.edu.in<br>
                <strong>Phone:</strong> +91-40-1234-5680<br>
                <strong>Office:</strong> Room 301, IT Block</p>
            </div>
        </div>
        
        <div class="card" style="margin-top: 2rem;">
            <h3>Send us a Message</h3>
            <form onsubmit="sendContactMessage(event)">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" id="contactName" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="contactEmail" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" id="contactSubject" placeholder="Subject of your inquiry" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea id="contactMessage" rows="5" placeholder="Your message" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    
    <div class="floating-action" onclick="scrollToTop()">↑</div>

    <!-- User Authentication Modal -->
    <div id="userAuth" class="auth-modal">
        <div class="auth-form">
            <span class="close" onclick="closeUserAuth()">&times;</span>
            <h2>🎓 Student Portal</h2>
            
            <div class="auth-tabs">
                <button class="auth-tab active" onclick="switchAuthTab('login')">Login</button>
                <button class="auth-tab" onclick="switchAuthTab('register')">Register</button>
            </div>

            <!-- Login Form -->
            <div id="loginContent" class="auth-content active">
                <div class="success-message" id="loginSuccess">Login successful! Welcome back.</div>
                <div class="form-group">
                    <label>Hall Ticket Number</label>
                    <input type="text" id="loginHallTicket" placeholder="Enter your hall ticket number" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" placeholder="Enter your password" required>
                </div>
                <div class="error-message" id="loginError">Invalid credentials! Please try again.</div>
                <button class="btn" onclick="userLogin()">Login</button>
                <p style="margin-top: 1rem; color: #666;">
                    Don't have an account? <a href="#" onclick="switchAuthTab('register')" style="color: #4CAF50;">Register here</a>
                </p>
            </div>

            <!-- Register Form -->
            <div id="registerContent" class="auth-content">
                <div class="success-message" id="registerSuccess">Registration successful! You can now login.</div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="registerName" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label>Hall Ticket Number</label>
                    <input type="text" id="registerHallTicket" placeholder="Enter your hall ticket number" required>
                </div>
                <div class="form-group">
                    <label>Gmail Address</label>
                    <input type="email" id="registerEmail" placeholder="Enter your Gmail address" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="registerPassword" placeholder="Create a password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" id="registerConfirmPassword" placeholder="Confirm your password" required>
                </div>
                <div class="form-group">
                    <label>Year of Study</label>
                    <select id="registerYear" required>
                        <option value="">Select Year</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
                <div class="error-message" id="registerError">Please check your details and try again.</div>
                <button class="btn" onclick="userRegister()">Register</button>
                <p style="margin-top: 1rem; color: #666;">
                    Already have an account? <a href="#" onclick="switchAuthTab('login')" style="color: #4CAF50;">Login here</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div id="adminLogin" class="auth-modal">
        <div class="auth-form">
            <span class="close" onclick="closeAdminLogin()">&times;</span>
            <h2>🔐 Admin Login</h2>
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="adminUsername" placeholder="Enter admin username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="adminPassword" placeholder="Enter admin password" required>
            </div>
            <div class="error-message" id="adminLoginError">Invalid credentials! Please try again.</div>
            <button class="btn" onclick="adminLogin()">Login</button>
            <button class="btn btn-secondary" onclick="closeAdminLogin()" style="margin-left: 1rem;">Cancel</button>
        </div>
    </div>

    <!-- Admin Panel -->
    <div id="adminPanel" class="admin-panel">
        <div class="admin-header">
            <h2>🛠️ Admin Dashboard</h2>
            <button class="logout-btn" onclick="adminLogout()">Logout</button>
        </div>
        <div class="admin-content">
            <div class="admin-tabs">
                <button class="admin-tab active" onclick="showAdminTab('faculty-tab')">Faculty Management</button>
                <button class="admin-tab" onclick="showAdminTab('student-tab')">Student Management</button>
                <button class="admin-tab" onclick="showAdminTab('announcement-tab')">Announcements</button>
                <button class="admin-tab" onclick="showAdminTab('attendance-tab')">Attendance</button>
                <button class="admin-tab" onclick="showAdminTab('users-tab')">User Management</button>
            </div>
    

            <!-- Faculty Management -->
            <div id="faculty-tab" class="admin-section active">
                <h3>Faculty Management</h3>
                <div class="success-message" id="facultySuccess">Faculty member updated successfully!</div>
                <div class="admin-grid">
                    <div class="card">
                        <h4>Add New Faculty</h4>
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" id="facultyName" placeholder="Faculty Name">
                        </div>
                        <div class="form-group">
                            <label>Designation</label>
                            <input type="text" id="facultyDesignation" placeholder="Professor/Associate Professor">
                        </div>
                        <div class="form-group">
                            <label>Specialization</label>
                            <input type="text" id="facultySpecialization" placeholder="Area of expertise">
                        </div>
                        <div class="form-group">
                            <label>Experience</label>
                            <input type="text" id="facultyExperience" placeholder="Years of experience">
                        </div>
                        <button class="btn" onclick="addFaculty()">Add Faculty</button>
                    </div>
                    <div class="card">
                        <h4>Current Faculty List</h4>
                        <div id="facultyList">
                            <p>• Dr. Rajesh Kumar - Head of Department</p>
                            <p>• Prof. Sunita Sharma - Professor</p>
                            <p>• Dr. Amit Mehta - Associate Professor</p>
                            <p>• Prof. Priya Gupta - Assistant Professor</p>
                            <p>• Dr. Rakesh Verma - Associate Professor</p>
                            <p>• Prof. Sneha Kapoor - Assistant Professor</p>
                            <p>• Dr. Vijay Tiwari - Professor</p>
                            <p>• Prof. Meera Reddy - Assistant Professor</p>
                            <p>• Dr. Anil Singh - Associate Professor</p>
                            <p>• Prof. Neha Khanna - Assistant Professor</p>
                            <p>• Dr. Deepak Patel - Associate Professor</p>
                            <p>• Prof. Sanjana Joshi - Assistant Professor</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Management -->
            <div id="student-tab" class="admin-section">
                <h3>Student Management</h3>
                <div class="success-message" id="studentSuccess">Student data updated successfully!</div>
                <div class="admin-grid">
                    <div class="card">
                        <h4>Student Statistics</h4>
                        <p><strong>Total Students:</strong> 500+</p>
                        <p><strong>1st Year:</strong> 130</p>
                        <p><strong>2nd Year:</strong> 125</p>
                        <p><strong>3rd Year:</strong> 120</p>
                        <p><strong>4th Year:</strong> 125</p>
                        <button class="btn btn-secondary">Generate Report</button>
                    </div>
                    <div class="card">
                        <h4>Recent Activities</h4>
                        <p>• Recently conducted a event on career guidence</p>
                        <p>• 250 active student accounts</p>
                        <p>• 75% attendance average</p>
                        <button class="btn">View Details</button>
                    </div>
                </div>
            </div>

            <!-- Announcements -->
            <div id="announcement-tab" class="admin-section">
                <h3>Manage Announcements</h3>
                <div class="success-message" id="announcementSuccess">Announcement added successfully!</div>
                <div class="admin-grid">
                    <div class="card">
                        <h4>Add New Announcement</h4>
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" id="announcementTitle" placeholder="Announcement title">
                        </div>
                        <div class="form-group">
                            <label>Content</label>
                            <textarea id="announcementContent" rows="4" placeholder="Announcement content"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select id="announcementPriority">
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <button class="btn" onclick="addAnnouncement()">Add Announcement</button>
                    </div>
                    <div class="card">
                        <h4>Recent Announcements</h4>
                        <div id="adminAnnouncementList">
                            <p>• Mid-Semester Examinations - July 28, 2025</p>
                            <p>• Guest Lecture on AI & ML - July 25, 2025</p>
                            <p>• Project Submission Deadline - July 20, 2025</p>
                        </div>
                        <button class="btn btn-secondary">View All</button>
                    </div>
                </div>
            </div>

            <!-- Attendance Management -->
            <div id="attendance-tab" class="admin-section">
                <h3>Attendance Management</h3>
                <div class="success-message" id="attendanceSuccess">Attendance data updated successfully!</div>
                <div class="admin-grid">
                    <div class="card">
                        <h4>Upload Attendance</h4>
                        <div class="form-group">
                            <label>Select Class</label>
                            <select id="attendanceClass">
                                <option>IT - 1st Year</option>
                                <option>IT - 2nd Year</option>
                                <option>IT - 3rd Year</option>
                                <option>IT - 4th Year</option>
                            </select>
                        </div>
                        <div class="upload-area" onclick="document.getElementById('adminAttendanceFile').click()">
                            <p>📁 Upload Attendance PDF</p>
                            <input type="file" id="adminAttendanceFile" accept=".pdf" style="display: none;" onchange="uploadAttendanceData()">
                        </div>
                        <button class="btn" onclick="processAttendanceData()">Process Attendance</button>
                    </div>
                    <div class="card">
                        <h4>Attendance Summary</h4>
                        <p><strong>Average Attendance:</strong> 92.5%</p>
                        <p><strong>Students with <75%:</strong> 12</p>
                        <p><strong>Students with >95%:</strong> 245</p>
                        <button class="btn btn-secondary">Generate Report</button>
                    </div>
                </div>
            </div>

            <!-- User Management -->
            <div id="users-tab" class="admin-section">
                <h3>User Management</h3>
                <div class="success-message" id="userSuccess">User data updated successfully!</div>
                <div class="admin-grid">
                    <div class="card">
                        <h4>Registered Users</h4>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Hall Ticket</th>
                                        <th>Email</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="usersList">
                                    <!-- Users will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <h4>User Statistics</h4>
                        <p><strong>Total Registered:</strong> <span id="totalUsers">0</span></p>
                        <p><strong>Active Users:</strong> <span id="activeUsers">0</span></p>
                        <p><strong>Recent Logins:</strong> <span id="recentLogins">0</span></p>
                        <button class="btn btn-secondary">Export Data</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Dashboard (Hidden by default, shown after login) -->
    <div id="studentDashboard" style="display: none;">
        <section class="section">
            <h2>Student Dashboard</h2>
            <div class="user-profile">
                <h3>Welcome, <span id="dashboardName"></span></h3>
                <p><strong>Hall Ticket:</strong> <span id="dashboardHallTicket"></span></p>
                <p><strong>Email:</strong> <span id="dashboardEmail"></span></p>
                <p><strong>Year:</strong> <span id="dashboardYear"></span></p>
                <button class="logout-btn" onclick="userLogout()">Logout</button>
            </div>
            
            <div class="cards">
                <div class="card">
                    <h3>📚 My Attendance</h3>
                    <p>View your subject-wise attendance and overall percentage.</p>
                    <button class="btn" onclick="openModal('studentAttendanceModal')">View Attendance</button>
                </div>
                <div class="card">
                    <h3>📊 Academic Performance</h3>
                    <p>Check your mid-semester marks and semester performance.</p>
                    <button class="btn" onclick="openModal('studentMarksModal')">View Marks</button>
                </div>
                <div class="card">
                    <h3>📋 Assignments</h3>
                    <p>View pending assignments and submission deadlines.</p>
                    <button class="btn" onclick="openModal('assignmentsModal')">View Assignments</button>
                </div>
            </div>
        </section>
    </div>

    <!-- Access Denied Modal -->
    <div id="accessDeniedModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('accessDeniedModal')">&times;</span>
            <h2>🔒 Access Restricted</h2>
            <div class="access-denied">
                <h3>Student Login Required</h3>
                <p>Please log in with your student credentials to access attendance and marks information.</p>
                <button class="btn" onclick="closeModal('accessDeniedModal'); showUserAuth();">Login Now</button>
            </div>
        </div>
    </div>

    <!-- Student Attendance Modal -->
    <div id="studentAttendanceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('studentAttendanceModal')">&times;</span>
            <h2>My Attendance Record</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Present</th>
                            <th>Total</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="studentAttendanceTable">
                        <!-- Attendance data will be populated here -->
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 2rem; text-align: center;">
                <h3>Overall Attendance: <span style="color: #4CAF50;" id="overallAttendance">0%</span></h3>
            </div>
        </div>
    </div>

    <!-- Student Marks Modal -->
    <div id="studentMarksModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('studentMarksModal')">&times;</span>
            <h2>Mid-Semester Marks</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Max Marks</th>
                            <th>Marks Obtained</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody id="studentMarksTable">
                        <!-- Marks data will be populated here -->
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 2rem; text-align: center;">
                <h3>CGPA: <span style="color: #4CAF50;" id="studentCGPA">0.0</span></h3>
            </div>
        </div>
    </div>

    <!-- Assignments Modal -->
    <div id="assignmentsModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('assignmentsModal')">&times;</span>
            <h2>Pending Assignments</h2>
            <div id="assignmentsList">
                <div class="announcement-item">
                    <div class="announcement-date">Due: August 5, 2025</div>
                    <h3>Database Design Project</h3>
                    <p>Design and implement a complete database system for a library management system.</p>
                </div>
                <div class="announcement-item">
                    <div class="announcement-date">Due: August 8, 2025</div>
                    <h3>Web Development Assignment</h3>
                    <p>Create a responsive website using HTML5, CSS3, and JavaScript with modern design principles.</p>
                </div>
                <div class="announcement-item">
                    <div class="announcement-date">Due: August 12, 2025</div>
                    <h3>Data Structures Lab</h3>
                    <p>Implement sorting algorithms and analyze their time complexity.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- General Attendance Modal -->
    <div id="attendanceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('attendanceModal')">&times;</span>
            <h2>Class Attendance Records</h2>
            <div class="form-group">
                <label>Select Class:</label>
                <select>
                    <option>IT - 1st Year</option>
                    <option>IT - 2nd Year</option>
                    <option>IT - 3rd Year</option>
                    <option>IT - 4th Year</option>
                </select>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Present Days</th>
                            <th>Total Days</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>20IT001</td>
                            <td>Demo Student</td>
                            <td>85</td>
                            <td>90</td>
                            <td>94.4%</td>
                        </tr>
                        <tr>
                            <td>20IT002</td>
                            <td>Priya Singh</td>
                            <td>88</td>
                            <td>90</td>
                            <td>97.8%</td>
                        </tr>
                        <tr>
                            <td>20IT003</td>
                            <td>Rohit Kumar</td>
                            <td>82</td>
                            <td>90</td>
                            <td>91.1%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Database simulation - In a real XAMPP setup, this would connect to MySQL
        let users = [];
        let announcements = [];
        let attendanceRecords = [];
        let marksRecords = [];
        let currentUser = null;
        let adminLoggedIn = false;

        // Initialize demo data
        function initializeDemoData() {
            users = [
                {
                    id: 1,
                    name: "Demo Student",
                    hallTicket: "20IT001",
                    email: "demo@gmail.com",
                    password: "demo123",
                    year: "3",
                    registeredAt: new Date().toISOString()
                }
            ];

            attendanceRecords = [
                { hallTicket: "20IT001", subject: "Data Structures", present: 28, total: 30 },
                { hallTicket: "20IT001", subject: "Database Management", present: 25, total: 30 },
                { hallTicket: "20IT001", subject: "Web Technologies", present: 29, total: 30 },
                { hallTicket: "20IT001", subject: "Operating Systems", present: 27, total: 30 }
            ];

            marksRecords = [
                { hallTicket: "20IT001", subject: "Data Structures", maxMarks: 50, obtained: 42, grade: "A" },
                { hallTicket: "20IT001", subject: "Database Management", maxMarks: 50, obtained: 38, grade: "B+" },
                { hallTicket: "20IT001", subject: "Web Technologies", maxMarks: 50, obtained: 45, grade: "A+" },
                { hallTicket: "20IT001", subject: "Operating Systems", maxMarks: 50, obtained: 40, grade: "A" }
            ];
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            initializeDemoData();
            updateAuthButtons();
            updateScrollIndicator();
            window.addEventListener('scroll', updateScrollIndicator);
        });

        // Scroll indicator
        function updateScrollIndicator() {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            document.querySelector('.scroll-indicator').style.width = scrollPercent + '%';
        }

        // Smooth scroll to top
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Login Check Functions
        function checkLoginAndShowAttendance() {
            if (currentUser) {
                loadStudentAttendance();
                openModal('studentAttendanceModal');
            } else {
                openModal('accessDeniedModal');
            }
        }

        function checkLoginAndShowMarks() {
            if (currentUser) {
                loadStudentMarks();
                openModal('studentMarksModal');
            } else {
                openModal('accessDeniedModal');
            }
        }

        // User Authentication Functions
        function showUserAuth() {
            document.getElementById('userAuth').style.display = 'flex';
        }

        function closeUserAuth() {
            document.getElementById('userAuth').style.display = 'none';
            clearUserAuthForms();
        }

        function switchAuthTab(tab) {
            document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.auth-content').forEach(c => c.classList.remove('active'));
            
            if (tab === 'login') {
                document.querySelector('.auth-tab:first-child').classList.add('active');
                document.getElementById('loginContent').classList.add('active');
            } else {
                document.querySelector('.auth-tab:last-child').classList.add('active');
                document.getElementById('registerContent').classList.add('active');
            }
            
            clearUserAuthForms();
        }

        function userRegister() {
            const name = document.getElementById('registerName').value;
            const hallTicket = document.getElementById('registerHallTicket').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('registerConfirmPassword').value;
            const year = document.getElementById('registerYear').value;

            if (!name || !hallTicket || !email || !password || !confirmPassword || !year) {
                showError('registerError', 'Please fill in all fields.');
                return;
            }

            if (password !== confirmPassword) {
                showError('registerError', 'Passwords do not match.');
                return;
            }

            if (!email.includes('@gmail.com')) {
                showError('registerError', 'Please use a valid Gmail address.');
                return;
            }

            if (users.find(u => u.hallTicket === hallTicket || u.email === email)) {
                showError('registerError', 'User with this hall ticket or email already exists.');
                return;
            }

            const newUser = {
                id: Date.now(),
                name,
                hallTicket,
                email,
                password,
                year,
                registeredAt: new Date().toISOString()
            };

            users.push(newUser);
            showSuccess('registerSuccess', 'Registration successful! You can now login.');
            setTimeout(() => {
                switchAuthTab('login');
            }, 2000);
        }

        function userLogin() {
            const hallTicket = document.getElementById('loginHallTicket').value;
            const password = document.getElementById('loginPassword').value;

            if (!hallTicket || !password) {
                showError('loginError', 'Please enter both hall ticket and password.');
                return;
            }

            const user = users.find(u => u.hallTicket === hallTicket && u.password === password);
            if (user) {
                currentUser = user;
                showSuccess('loginSuccess', 'Login successful! Welcome back.');
                setTimeout(() => {
                    closeUserAuth();
                    updateAuthButtons();
                    showWelcomeMessage();
                }, 1500);
            } else {
                showError('loginError', 'Invalid credentials! Please try again.');
            }
        }

        function userLogout() {
            currentUser = null;
            updateAuthButtons();
            hideWelcomeMessage();
            document.getElementById('studentDashboard').style.display = 'none';
        }

        // Admin Functions
        function showAdminLogin() {
            document.getElementById('adminLogin').style.display = 'flex';
        }

        function closeAdminLogin() {
            document.getElementById('adminLogin').style.display = 'none';
            clearAdminAuthForms();
        }

        function adminLogin() {
            const username = document.getElementById('adminUsername').value;
            const password = document.getElementById('adminPassword').value;

            if (username === 'admin' && password === 'admin123') {
                adminLoggedIn = true;
                closeAdminLogin();
                document.getElementById('adminPanel').style.display = 'block';
                updateUsersList();
                updateUserStats();
            } else {
                showError('adminLoginError', 'Invalid credentials! Please try again.');
            }
        }

        function adminLogout() {
            adminLoggedIn = false;
            document.getElementById('adminPanel').style.display = 'none';
        }

        function showAdminTab(tabId) {
            document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }

        // Faculty Management
        function addFaculty() {
            const name = document.getElementById('facultyName').value;
            const designation = document.getElementById('facultyDesignation').value;
            const specialization = document.getElementById('facultySpecialization').value;
            const experience = document.getElementById('facultyExperience').value;

            if (name && designation && specialization && experience) {
                const facultyList = document.getElementById('facultyList');
                facultyList.innerHTML += `<p>• ${name} - ${designation}</p>`;
                
                showSuccess('facultySuccess', 'Faculty member added successfully!');
                clearFacultyForm();
            }
        }

        function clearFacultyForm() {
            document.getElementById('facultyName').value = '';
            document.getElementById('facultyDesignation').value = '';
            document.getElementById('facultySpecialization').value = '';
            document.getElementById('facultyExperience').value = '';
        }

        // Announcement Management
        function addAnnouncement() {
            const title = document.getElementById('announcementTitle').value;
            const content = document.getElementById('announcementContent').value;
            const priority = document.getElementById('announcementPriority').value;

            if (title && content) {
                const date = new Date().toLocaleDateString();
                const announcementsList = document.getElementById('announcementsList');
                
                const newAnnouncement = document.createElement('div');
                newAnnouncement.className = 'announcement-item';
                newAnnouncement.innerHTML = `
                    <div class="announcement-date">${date}</div>
                    <h3>${title}</h3>
                    <p>${content}</p>
                `;
                
                announcementsList.insertBefore(newAnnouncement, announcementsList.firstChild);
                
                showSuccess('announcementSuccess', 'Announcement added successfully!');
                clearAnnouncementForm();
            }
        }

        function clearAnnouncementForm() {
            document.getElementById('announcementTitle').value = '';
            document.getElementById('announcementContent').value = '';
            document.getElementById('announcementPriority').value = 'normal';
        }

        // Attendance Management
        function uploadAttendanceData() {
            const file = document.getElementById('adminAttendanceFile').files[0];
            if (file) {
                showSuccess('attendanceSuccess', 'Attendance file uploaded successfully!');
            }
        }

        function processAttendanceData() {
            showSuccess('attendanceSuccess', 'Attendance data processed and updated!');
        }

        // Student Data Loading
        function loadStudentAttendance() {
            if (!currentUser) return;
            
            const studentAttendance = attendanceRecords.filter(record => 
                record.hallTicket === currentUser.hallTicket
            );
            
            const tableBody = document.getElementById('studentAttendanceTable');
            tableBody.innerHTML = '';
            
            let totalPresent = 0, totalClasses = 0;
            
            studentAttendance.forEach(record => {
                const percentage = ((record.present / record.total) * 100).toFixed(1);
                const status = percentage >= 95 ? 'Excellent' : percentage >= 85 ? 'Good' : 'Average';
                const statusColor = percentage >= 95 ? '#4CAF50' : percentage >= 85 ? '#4CAF50' : '#ff9800';
                
                totalPresent += record.present;
                totalClasses += record.total;
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.subject}</td>
                    <td>${record.present}</td>
                    <td>${record.total}</td>
                    <td>${percentage}%</td>
                    <td style="color: ${statusColor}">${status}</td>
                `;
                tableBody.appendChild(row);
            });
            
            const overallPercentage = ((totalPresent / totalClasses) * 100).toFixed(1);
            document.getElementById('overallAttendance').textContent = overallPercentage + '%';
        }

        function loadStudentMarks() {
            if (!currentUser) return;
            
            const studentMarks = marksRecords.filter(record => 
                record.hallTicket === currentUser.hallTicket
            );
            
            const tableBody = document.getElementById('studentMarksTable');
            tableBody.innerHTML = '';
            
            let totalMarks = 0, totalMaxMarks = 0;
            
            studentMarks.forEach(record => {
                totalMarks += record.obtained;
                totalMaxMarks += record.maxMarks;
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.subject}</td>
                    <td>${record.maxMarks}</td>
                    <td>${record.obtained}</td>
                    <td>${record.grade}</td>
                `;
                tableBody.appendChild(row);
            });
            
            const cgpa = ((totalMarks / totalMaxMarks) * 10).toFixed(1);
            document.getElementById('studentCGPA').textContent = cgpa;
        }

        // User Management
        function updateUsersList() {
            const usersList = document.getElementById('usersList');
            usersList.innerHTML = '';
            
            users.forEach(user => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${user.name}</td>
                    <td>${user.hallTicket}</td>
                    <td>${user.email}</td>
                    <td>${user.year}${getYearSuffix(user.year)} Year</td>
                    <td style="color: #4CAF50;">Active</td>
                `;
                usersList.appendChild(row);
            });
        }

        function updateUserStats() {
            document.getElementById('totalUsers').textContent = users.length;
            document.getElementById('activeUsers').textContent = users.length;
            document.getElementById('recentLogins').textContent = currentUser ? '1' : '0';
        }

        function getYearSuffix(year) {
            switch(year) {
                case '1': return 'st';
                case '2': return 'nd';
                case '3': return 'rd';
                case '4': return 'th';
                default: return 'th';
            }
        }

        // Contact Form
        function sendContactMessage(event) {
            event.preventDefault();
            
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const subject = document.getElementById('contactSubject').value;
            const message = document.getElementById('contactMessage').value;
            
            if (name && email && subject && message) {
                alert('Thank you for your message! We will get back to you soon.');
                event.target.reset();
            }
        }

        // UI Helper Functions
        function updateAuthButtons() {
            const authButtons = document.getElementById('authButtons');
            
            if (currentUser) {
                authButtons.innerHTML = `
                    <span style="color: white; margin-right: 1rem;">Welcome, ${currentUser.name}!</span>
                    <button onclick="userLogout()" class="auth-btn">Logout</button>
                `;
            } else {
                authButtons.innerHTML = `
                    <a href="#" onclick="showUserAuth()" class="auth-btn">Student Login</a>
                    <a href="#" onclick="showAdminLogin()" class="auth-btn admin">Admin</a>
                `;
            }
        }

        function showWelcomeMessage() {
            const welcomeMsg = document.getElementById('welcomeMessage');
            const userName = document.getElementById('userName');
            
            if (currentUser) {
                userName.textContent = currentUser.name;
                welcomeMsg.style.display = 'block';
            }
        }

        function hideWelcomeMessage() {
            document.getElementById('welcomeMessage').style.display = 'none';
        }

        function showError(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.style.display = 'block';
            setTimeout(() => {
                element.style.display = 'none';
            }, 5000);
        }

        function showSuccess(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.style.display = 'block';
            setTimeout(() => {
                element.style.display = 'none';
            }, 3000);
        }

        function clearUserAuthForms() {
            // Clear login form
            document.getElementById('loginHallTicket').value = '';
            document.getElementById('loginPassword').value = '';
            
            // Clear register form
            document.getElementById('registerName').value = '';
            document.getElementById('registerHallTicket').value = '';
            document.getElementById('registerEmail').value = '';
            document.getElementById('registerPassword').value = '';
            document.getElementById('registerConfirmPassword').value = '';
            document.getElementById('registerYear').value = '';
            
            // Hide messages
            document.querySelectorAll('.error-message, .success-message').forEach(msg => {
                msg.style.display = 'none';
            });
        }

        function clearAdminAuthForms() {
            document.getElementById('adminUsername').value = '';
            document.getElementById('adminPassword').value = '';
            document.getElementById('adminLoginError').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal, .auth-modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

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

        // Mobile menu toggle
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('active');
        });

        // Form validation
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validateHallTicket(hallTicket) {
            const re = /^[0-9]{2}[A-Z]{2}[0-9]{3}$/;
            return re.test(hallTicket);
        }

        // Initialize floating action button
        document.querySelector('.floating-action').addEventListener('click', scrollToTop);

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(26, 35, 126, 0.98)';
            } else {
                navbar.style.background = 'rgba(26, 35, 126, 0.95)';
            }
        });

        // Add animation to cards on scroll
        function animateOnScroll() {
            const cards = document.querySelectorAll('.card, .faculty-card, .stat-card');
            
            cards.forEach(card => {
                const cardTop = card.getBoundingClientRect().top;
                const cardVisible = 150;
                
                if (cardTop < window.innerHeight - cardVisible) {
                    card.style.animation = 'fadeInUp 0.6s ease-out forwards';
                }
            });
        }

        window.addEventListener('scroll', animateOnScroll);

        // Database simulation functions (for XAMPP integration)
        function saveToDatabase(table, data) {
            // In a real XAMPP setup, this would make AJAX calls to PHP scripts
            // that interact with MySQL database
            console.log(`Saving to ${table}:`, data);
            
            // Simulate API call
            return new Promise((resolve) => {
                setTimeout(() => {
                    resolve({ success: true, id: Date.now() });
                }, 500);
            });
        }

        function loadFromDatabase(table, conditions = {}) {
            // In a real XAMPP setup, this would make AJAX calls to PHP scripts
            console.log(`Loading from ${table} with conditions:`, conditions);
            
            // Simulate API call
            return new Promise((resolve) => {
                setTimeout(() => {
                    resolve({ success: true, data: [] });
                }, 500);
            });
        }

        // Export functions for database integration
        window.itDepartment = {
            saveUser: (userData) => saveToDatabase('users', userData),
            loadUsers: () => loadFromDatabase('users'),
            saveAttendance: (attendanceData) => saveToDatabase('attendance', attendanceData),
            loadAttendance: (hallTicket) => loadFromDatabase('attendance', { hallTicket }),
            saveMarks: (marksData) => saveToDatabase('marks', marksData),
            loadMarks: (hallTicket) => loadFromDatabase('marks', { hallTicket }),
            saveAnnouncement: (announcementData) => saveToDatabase('announcements', announcementData),
            loadAnnouncements: () => loadFromDatabase('announcements')
        };
        
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resource Hub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
        }

        .section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #1a237e;
            font-weight: 700;
        }

        h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #1a237e;
        }

        h4 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #1a237e;
        }

        /* Resource Hub Styles */
        .resource-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .resource-category {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #4CAF50;
        }

        .resource-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .resource-category.hidden {
            display: none;
        }

        .resource-icon {
            font-size: 3rem;
            color: #4CAF50;
            margin-bottom: 1rem;
        }

        .resource-list {
            margin-top: 1rem;
        }

        .resource-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem;
            margin-bottom: 0.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .resource-item:hover {
            background: #e8f5e8;
            transform: translateX(5px);
        }

        .download-section {
            background: linear-gradient(135deg, #1a237e, #3f51b5);
            color: white;
            padding: 3rem;
            border-radius: 15px;
            margin-top: 3rem;
            text-align: center;
        }

        .download-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .download-item {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .download-item:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }

        .search-bar {
            margin: 2rem 0;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 1.2rem;
        }

        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.8rem 2rem;
            border: 2px solid #4CAF50;
            background: transparent;
            color: #4CAF50;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: #4CAF50;
            color: white;
        }

        .btn-action {
            background: #4CAF50;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background: #45a049;
            transform: translateY(-1px);
        }

        .btn-download {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            border: none;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .admin-panel {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .admin-tab {
            background: #1a237e;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .admin-tab:hover {
            background: #3f51b5;
            transform: translateY(-2px);
        }

        .admin-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #000;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: center;
            border: 1px solid #c3e6cb;
        }

        .footer {
            background: #1a237e;
            color: white;
            text-align: center;
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section {
                padding: 2rem 1rem;
            }
            
            .resource-categories {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .download-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .filter-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Resource Hub Section -->
    <section id="resource-hub" class="section">
        <h2>📚 Resource Hub</h2>
        
        <!-- Search Bar -->
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" id="resourceSearch" placeholder="Search for resources, notes, papers..." onkeyup="filterResources()">
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterByCategory('all')">All Resources</button>
            <button class="filter-tab" onclick="filterByCategory('notes')">Study Notes</button>
            <button class="filter-tab" onclick="filterByCategory('papers')">Question Papers</button>
            <button class="filter-tab" onclick="filterByCategory('projects')">Project Guides</button>
            <button class="filter-tab" onclick="filterByCategory('software')">Software</button>
            <button class="filter-tab" onclick="filterByCategory('tutorials')">Tutorials</button>
        </div>

        <!-- Resource Categories -->
        <div class="resource-categories" id="resourceGrid">
            <div class="resource-category" data-category="notes">
                <div class="resource-icon">📖</div>
                <h3>Study Notes & Materials</h3>
                <p>Comprehensive study materials for all subjects and semesters</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="downloadResource('ds-notes', 'Data Structures Complete Notes - 2024')">
                        <span>📄 Data Structures Notes</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('dbms-notes', 'Database Management Systems - Comprehensive Guide')">
                        <span>📄 DBMS Complete Notes</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('os-notes', 'Operating Systems - Theory and Practice')">
                        <span>📄 Operating Systems</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('web-notes', 'Web Technologies - HTML, CSS, JavaScript')">
                        <span>📄 Web Technologies</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('java-notes', 'Java Programming - Complete Tutorial')">
                        <span>📄 Java Programming</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('python-notes', 'Python for Beginners - Complete Guide')">
                        <span>📄 Python Programming</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                </div>
            </div>

            <div class="resource-category" data-category="papers">
                <div class="resource-icon">📝</div>
                <h3>Previous Question Papers</h3>
                <p>Past examination papers for better preparation</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="downloadResource('mid1-2024', 'Mid-1 Examination Papers 2024 - All Subjects')">
                        <span>📋 Mid-1 Papers 2024</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('mid2-2024', 'Mid-2 Examination Papers 2024 - All Subjects')">
                        <span>📋 Mid-2 Papers 2024</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('sem-2024', 'Semester End Papers 2024 - Complete Set')">
                        <span>📋 Semester Papers 2024</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('model-papers', 'Model Question Papers - Practice Set')">
                        <span>📋 Model Question Papers</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                </div>
            </div>

            <div class="resource-category" data-category="projects">
                <div class="resource-icon">💻</div>
                <h3>Project Guides & Source Code</h3>
                <p>Complete project documentation and source codes</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="downloadResource('web-projects', 'Web Development Projects with Source Code')">
                        <span>🌐 Web Development Projects</span>
                        <button class="btn-action">Download ZIP</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('mobile-projects', 'Mobile App Development Projects')">
                        <span>📱 Mobile App Projects</span>
                        <button class="btn-action">Download ZIP</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('ml-projects', 'Machine Learning Projects with Datasets')">
                        <span>🤖 Machine Learning Projects</span>
                        <button class="btn-action">Download ZIP</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('final-year', 'Final Year Project Ideas and Guidelines')">
                        <span>🎓 Final Year Project Ideas</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                </div>
            </div>

            <div class="resource-category" data-category="software">
                <div class="resource-icon">⚙</div>
                <h3>Software & Tools</h3>
                <p>Essential software and development tools</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="downloadResource('ide-setup', 'IDE Installation and Setup Guide')">
                        <span>🔧 IDE Installation Guides</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('dev-tools', 'Essential Development Tools List')">
                        <span>🛠 Development Tools List</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('git-guide', 'Git and GitHub Complete Guide')">
                        <span>📚 Git & GitHub Guide</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('docker-guide', 'Docker Containerization Guide')">
                        <span>🐳 Docker Guide</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                </div>
            </div>

            <div class="resource-category" data-category="tutorials">
                <div class="resource-icon">🎬</div>
                <h3>Video Tutorials & Courses</h3>
                <p>Step-by-step video tutorials and online courses</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="openVideoTutorial('programming')">
                        <span>📺 Programming Basics</span>
                        <button class="btn-action">Watch Online</button>
                    </div>
                    <div class="resource-item" onclick="openVideoTutorial('algorithms')">
                        <span>📺 Algorithm Tutorials</span>
                        <button class="btn-action">Watch Online</button>
                    </div>
                    <div class="resource-item" onclick="openVideoTutorial('web-dev')">
                        <span>📺 Web Development Course</span>
                        <button class="btn-action">Watch Online</button>
                    </div>
                    <div class="resource-item" onclick="openVideoTutorial('ai-ml')">
                        <span>📺 AI/ML Fundamentals</span>
                        <button class="btn-action">Watch Online</button>
                    </div>
                </div>
            </div>

            <div class="resource-category" data-category="competitive">
                <div class="resource-icon">🏅</div>
                <h3>Competitive Programming</h3>
                <p>Resources for coding competitions and interviews</p>
                <div class="resource-list">
                    <div class="resource-item" onclick="downloadResource('coding-problems', 'Coding Problem Sets with Solutions')">
                        <span>⚡ Coding Problem Sets</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('interview-prep', 'Technical Interview Preparation Guide')">
                        <span>💼 Interview Preparation</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('placement-guide', 'Campus Placement Preparation')">
                        <span>📊 Placement Preparation Guide</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                    <div class="resource-item" onclick="downloadResource('leetcode-solutions', 'LeetCode Problem Solutions')">
                        <span>🔥 LeetCode Solutions</span>
                        <button class="btn-action">Download PDF</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Downloads Section -->
        <div class="download-section">
            <h3>🚀 Quick Downloads</h3>
            <p>Most popular resources for quick access</p>
            <div class="download-grid">
                <div class="download-item" onclick="downloadResource('syllabus', 'Complete Academic Syllabus 2024-25')">
                    <h4>📋 Complete Syllabus</h4>
                    <p>All semester syllabus in one place</p>
                    <div class="btn-download">Download PDF</div>
                </div>
                <div class="download-item" onclick="downloadResource('timetable', 'Academic Timetable 2024-25')">
                    <h4>🕐 Time Tables</h4>
                    <p>Current semester class schedules</p>
                    <div class="btn-download">Download PDF</div>
                </div>
                <div class="download-item" onclick="downloadResource('calendar', 'Academic Calendar 2024-25')">
                    <h4>📅 Academic Calendar</h4>
                    <p>Important dates and deadlines</p>
                    <div class="btn-download">Download PDF</div>
                </div>
                <div class="download-item" onclick="downloadResource('handbook', 'Student Handbook 2024-25')">
                    <h4>📚 Student Handbook</h4>
                    <p>Complete guide for students</p>
                    <div class="btn-download">Download PDF</div>
                </div>
            </div>
        </div>

        <!-- Resource Management Panel -->
        <div id="admin-resource-panel" class="admin-panel" style="margin-top: 3rem;">
            <button class="admin-tab" onclick="showAdminTab('resource-management')">📊 Resource Management</button>
            <button class="admin-tab" onclick="showUploadModal()">➕ Upload New Resource</button>
        </div>

        <!-- Resource Management Stats -->
        <div id="resource-management" class="admin-section" style="display: none;">
            <h3>⚙️ Resource Database Management</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number" id="totalResources">42</div>
                    <div>Total Resources</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalPDFs">28</div>
                    <div>PDF Documents</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalPapers">12</div>
                    <div>Question Papers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalDownloads">1,847</div>
                    <div>Total Downloads</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Download Modal -->
    <div id="downloadModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modalContent">
                <h3>📥 Resource Download</h3>
                <div class="success-message">
                    <p><strong>Download Started!</strong></p>
                    <p id="downloadMessage">Your resource is being prepared for download...</p>
                </div>
                <p>File: <strong id="fileName"></strong></p>
                <p>Size: <strong id="fileSize"></strong></p>
                <p>Type: <strong id="fileType"></strong></p>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUploadModal()">&times;</span>
            <h3>📤 Upload New Resource</h3>
            <div id="uploadForm">
                <div class="form-group">
                    <label>Resource Title</label>
                    <input type="text" id="resourceTitle" placeholder="Enter resource title">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select id="resourceCategory">
                        <option value="notes">Study Notes</option>
                        <option value="papers">Question Papers</option>
                        <option value="projects">Projects</option>
                        <option value="software">Software</option>
                        <option value="tutorials">Tutorials</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="resourceDescription" placeholder="Enter resource description"></textarea>
                </div>
                <button class="btn-action" onclick="simulateUpload()">Upload Resource</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#faculty">Faculty</a>
                <a href="#academics">Academics</a>
                <a href="#contact">Contact</a>
            </div>
            <p>&copy; 2025 Anurag Engineering College - Information Technology Department. All rights reserved.</p>
            <p>Contact: it.dept@anurag.edu.in | Phone: +91-40-1234-5678</p>
        </div>
    </footer>


    <script>
        // Global variables
        let currentFilter = 'all';
        let downloadCount = 1847;

        // Filter functions
        function filterByCategory(category) {
            currentFilter = category;
            
            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filter categories
            const categories = document.querySelectorAll('.resource-category');
            categories.forEach(cat => {
                if (category === 'all' || cat.dataset.category === category) {
                    cat.classList.remove('hidden');
                } else {
                    cat.classList.add('hidden');
                }
            });
        }

        function filterResources() {
            const searchTerm = document.getElementById('resourceSearch').value.toLowerCase();
            const categories = document.querySelectorAll('.resource-category');
            
            categories.forEach(category => {
                const title = category.querySelector('h3').textContent.toLowerCase();
                const description = category.querySelector('p').textContent.toLowerCase();
                const items = Array.from(category.querySelectorAll('.resource-item span')).map(item => item.textContent.toLowerCase());
                
                const matches = title.includes(searchTerm) || 
                               description.includes(searchTerm) || 
                               items.some(item => item.includes(searchTerm));
                
                if (matches && (currentFilter === 'all' || category.dataset.category === currentFilter)) {
                    category.classList.remove('hidden');
                } else {
                    category.classList.add('hidden');
                }
            });
        }

        // Download function
        function downloadResource(resourceId, resourceName) {
            // Simulate file details
            const fileDetails = {
                'ds-notes': { size: '2.5 MB', type: 'PDF Document' },
                'dbms-notes': { size: '3.2 MB', type: 'PDF Document' },
                'os-notes': { size: '4.1 MB', type: 'PDF Document' },
                'web-notes': { size: '2.8 MB', type: 'PDF Document' },
                'java-notes': { size: '3.5 MB', type: 'PDF Document' },
                'python-notes': { size: '2.9 MB', type: 'PDF Document' },
                'mid1-2024': { size: '1.8 MB', type: 'PDF Document' },
                'mid2-2024': { size: '1.9 MB', type: 'PDF Document' },
                'sem-2024': { size: '2.1 MB', type: 'PDF Document' },
                'model-papers': { size: '2.3 MB', type: 'PDF Document' },
                'web-projects': { size: '15.2 MB', type: 'ZIP Archive' },
                'mobile-projects': { size: '12.8 MB', type: 'ZIP Archive' },
                'ml-projects': { size: '25.4 MB', type: 'ZIP Archive' },
                'final-year': { size: '5.6 MB', type: 'PDF Document' },
                'ide-setup': { size: '3.1 MB', type: 'PDF Document' },
                'dev-tools': { size: '1.2 MB', type: 'PDF Document' },
                'git-guide': { size: '2.7 MB', type: 'PDF Document' },
                'docker-guide': { size: '4.3 MB', type: 'PDF Document' },
                'coding-problems': { size: '8.5 MB', type: 'PDF Document' },
                'interview-prep': { size: '6.2 MB', type: 'PDF Document' },
                'placement-guide': { size: '4.8 MB', type: 'PDF Document' },
                'leetcode-solutions': { size: '12.3 MB', type: 'PDF Document' },
                'syllabus': { size: '1.5 MB', type: 'PDF Document' },
                'timetable': { size: '0.8 MB', type: 'PDF Document' },
                'calendar': { size: '1.1 MB', type: 'PDF Document' },
                'handbook': { size: '7.2 MB', type: 'PDF Document' }
            };

            const details = fileDetails[resourceId] || { size: '2.0 MB', type: 'PDF Document' };
            
            // Update modal content
            document.getElementById('fileName').textContent = resourceName;
            document.getElementById('fileSize').textContent = details.size;
            document.getElementById('fileType').textContent = details.type;
            document.getElementById('downloadMessage').textContent = `Downloading "${resourceName}"...`;
            
            // Show modal
            document.getElementById('downloadModal').style.display = 'block';
            
            // Update download count
            downloadCount++;
            document.getElementById('totalDownloads').textContent = downloadCount.toLocaleString();
            
            // Simulate download completion
            setTimeout(() => {
                document.getElementById('downloadMessage').textContent = 'Download completed successfully!';
            }, 2000);
        }

        // Video tutorial function
        function openVideoTutorial(tutorialType) {
            const tutorials = {
                'programming': 'https://www.youtube.com/watch?v=programming-basics',
                'algorithms': 'https://www.youtube.com/watch?v=algorithm-tutorials',
                'web-dev': 'https://www.youtube.com/watch?v=web-development',
                'ai-ml': 'https://www.youtube.com/watch?v=ai-ml-fundamentals'
            };
            
            // In a real application, you would open the actual video URL
            alert(`Opening ${tutorialType} video tutorial...\nThis would redirect to: ${tutorials[tutorialType] || 'tutorial-url'}`);
        }

        // Modal functions
        function closeModal() {
            document.getElementById('downloadModal').style.display = 'none';
        }

        function showUploadModal() {
            document.getElementById('uploadModal').style.display = 'block';
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
        }

        function simulateUpload() {
            const title = document.getElementById('resourceTitle').value;
            const category = document.getElementById('resourceCategory').value;
            const description = document.getElementById('resourceDescription').value;
            
            if (!title.trim()) {
                alert('Please enter a resource title');
                return;
            }
            
            // Simulate upload process
            alert(`Resource "${title}" has been uploaded successfully!\nCategory: ${category}\nDescription: ${description}`);
            
            // Clear form
            document.getElementById('resourceTitle').value = '';
            document.getElementById('resourceDescription').value = '';
            
            // Update stats
            const totalResources = document.getElementById('totalResources');
            totalResources.textContent = parseInt(totalResources.textContent) + 1;
            
            closeUploadModal();
        }

        // Admin panel functions
        function showAdminTab(tabName) {
            const adminSection = document.getElementById('resource-management');
            
            if (adminSection.style.display === 'none' || adminSection.style.display === '') {
                adminSection.style.display = 'block';
            } else {
                adminSection.style.display = 'none';
            }
        }

        // Navigation functions - removed since no navigation bar
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            const downloadModal = document.getElementById('downloadModal');
            const uploadModal = document.getElementById('uploadModal');
            
            if (event.target === downloadModal) {
                downloadModal.style.display = 'none';
            }
            if (event.target === uploadModal) {
                uploadModal.style.display = 'none';
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial stats with animation
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const finalNumber = parseInt(stat.textContent.replace(',', ''));
                let currentNumber = 0;
                const increment = finalNumber / 50;
                
                const timer = setInterval(() => {
                    currentNumber += increment;
                    if (currentNumber >= finalNumber) {
                        stat.textContent = finalNumber.toLocaleString();
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(currentNumber).toLocaleString();
                    }
                }, 20);
            });
            
            // Add hover effects to resource items
            document.querySelectorAll('.resource-item').forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(10px)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
            
            console.log('Resource Hub initialized successfully!');
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Escape key to close modals
            if (e.key === 'Escape') {
                closeModal();
                closeUploadModal();
            }
            
            // Ctrl+F to focus search
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                document.getElementById('resourceSearch').focus();
            }
        });
    </script>
</body>
</html>
