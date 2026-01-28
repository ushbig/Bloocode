<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Techni - API Documentation</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@3/swagger-ui.css">
    <style>
        html {
            box-sizing: border-box;
            overflow: -moz-scrollbars-vertical;
            overflow-y: scroll;
        }

        *, *:before, *:after {
            box-sizing: inherit;
        }

        body {
            margin: 0;
            padding: 0;
            background: #fafafa;
            font-family: sans-serif;
        }

        .swagger-ui {
            max-width: 100%;
        }

        .topbar {
            background-color: #1b1b18;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .topbar h1 {
            color: white;
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .home-link {
            position: absolute;
            left: 20px;
            top: 20px;
            color: white;
            text-decoration: none;
            background: #333;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
        }

        .home-link:hover {
            background: #555;
        }
    </style>
</head>

<body>
    <div class="topbar">
        <a href="/" class="home-link">← Back to Home</a>
        <h1>🚀 Techni API Documentation</h1>
    </div>
    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@3/swagger-ui-bundle.js"></script>
    <script>
        window.onload = function() {
            window.ui = SwaggerUIBundle({
                url: "{{ asset('storage/api-docs.yaml') }}",
                dom_id: '#swagger-ui',
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIBundle.SwaggerUIStandalonePreset
                ],
                layout: "BaseLayout",
                requestInterceptor: (request) => {
                    return request;
                }
            })
        }
    </script>
</body>

</html>
