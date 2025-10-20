<x-layout>
    <x-slot:title>
        Viewer Page
    </x-slot:title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .content-section {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .content-section:nth-child(even) {
            flex-direction: row-reverse;
        }

        .text-content {
            flex: 1;
            padding: 20px;
        }

        .image-content {
            flex: 1;
            text-align: center;
        }

        img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        h1 {
            color: #333;
        }

        h2 {
            color: #555;
            margin-bottom: 15px;
        }

        p {
            line-height: 1.6;
            color: #666;
        }
    </style>
    <div class="container">
        <div class="header">
            <h1>Welcome to Our Gallery</h1>
            <p>Discover amazing content with beautiful visuals</p>
        </div>

        <div class="content-section">
            <div class="text-content">
                <h2>Nature's Beauty</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
            </div>
            <div class="image-content">
                <img src="https://via.placeholder.com/400x300/4CAF50/ffffff?text=Nature" alt="Nature Scene">
            </div>
        </div>

        <div class="content-section">
            <div class="text-content">
                <h2>Technology Innovation</h2>
                <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                <p>Accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis.</p>
            </div>
            <div class="image-content">
                <img src="https://via.placeholder.com/400x300/2196F3/ffffff?text=Technology" alt="Technology">
            </div>
        </div>

        <div class="content-section">
            <div class="text-content">
                <h2>Creative Design</h2>
                <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias.</p>
                <p>Excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi.</p>
            </div>
            <div class="image-content">
                <img src="https://via.placeholder.com/400x300/FF9800/ffffff?text=Design" alt="Creative Design">
            </div>
        </div>
    </div>
</x-layout>
