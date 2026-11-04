<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'laravel')</title>
    <style>                                                                                                          
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
                font-family: -apple-system,
                BlinkMacSystemFont, "Segoe UI",
                Roboto, 
                sans-serif;
            }                                                                                   
            body { 
                background: #f8fafc;
                color: #1e293b;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }      
            .site-header {
                background: #ffffff;
                border-bottom: 1px solid #e2e8f0;
                padding: 1rem 2rem;
                display: flex;     
                justify-content: space-between;
                align-items: center; 
            }                                                       
  		    .logo a {
                font-weight: 700;
                font-size: 1.25rem;
                text-decoration: none;
                color: #ef4444;
            }                     
            .nav-menu a {
                margin-left: 1.5rem;
                text-decoration: none;
                color: #475569;
                font-weight: 500; 
            }                
            .nav-menu a:hover {
                color: #ef4444;
            }                                                                        
            .container {
                flex: 1;
                max-width: 900px;
                width: 100%;
                margin: 2rem auto;
                padding: 0 1rem;
            }                   
            .site-footer {
                background: #ffffff;
                border-top: 1px solid #e2e8f0;
                padding: 1.5rem;
                text-align: center;      
                color: #94a3b8;
                font-size: 0.875rem;
            }                                                                       
            .card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 1.5rem;
                box-shadow: 0   
                1px 3px rgba(0,0,0,0.05); }                                                                                  
	</style>
</head>

<body>
    @include('partials.header')

    <main class="container">                                                                                         
        @yield('content')                                                                                            
    </main>    

    @include('partials.footer')
</body>
</html>