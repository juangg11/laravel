<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Mi App</title>
    <style>
        /* Reset y base */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        /* Container */
        .container { 
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px; 
        }
        
        /* Títulos */
        h1 { 
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 3px solid #5a96beff;
            padding-bottom: 10px;
        }
        
        /* Tablas */
        table { 
            border-collapse: collapse; 
            width: 100%; 
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th { 
            background-color: #80b8ddff;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        td { 
            padding: 12px 15px; 
            border-bottom: 1px solid #eee;
        }
        tr:hover { background-color: #f8f9fa; }
        tr:last-child td { border-bottom: none; }
        
        /* Botones */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover { background-color: #2980b9; color: white}
        .btn-small { padding: 5px 10px; font-size: 12px; }
        .btn-primary { background-color: #3498db; }
        .btn-warning { background-color: #f39c12; }
        .btn-warning:hover { background-color: #e67e22; }
        .btn-danger { background-color: #e74c3c; }
        .btn-danger:hover { background-color: #c0392b; }
        
        /* Formularios */
        .form { 
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 600px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            outline: none;
            border-color: #3498db;
        }
        .form-control.is-invalid { border-color: #e74c3c; }
        textarea.form-control { resize: vertical; min-height: 120px; }
        .form-actions { margin-top: 20px; }
        .form-actions .btn { margin-right: 10px; }
        
        /* Alertas */
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-danger {
            background-color: #fce4e4;
            border: 1px solid #e74c3c;
            color: #c0392b;
        }
        .alert ul { margin-left: 20px; }
        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        
        /* Artículo detalle */
        .article-detail {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .article-meta {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .article-meta p { margin: 5px 0; }
        .article-body {
            margin-bottom: 30px;
            padding: 20px 0;
            border-top: 1px solid #eee;
        }
        .article-actions { padding-top: 20px; border-top: 1px solid #eee; }
        .article-actions .btn { margin-right: 10px; }
        
        /* Utilidades */
        .mb-20 { margin-bottom: 20px; }
        a { color: #3498db; }
        a:hover { color: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>