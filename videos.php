<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .video-display {
            margin-bottom: 30px;
            display: none;
        }

        .video-display.active {
            display: block;
        }

        .youtube-video {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            margin-bottom: 20px;
        }

        .youtube-video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 15px;
        }

        .video-info {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
        }

        .video-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .video-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 15px;
        }

        .close-video {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .close-video:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .youtube-btn {
            background: #ff0000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: bold;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .youtube-btn:hover {
            background: #cc0000;
            transform: translateY(-2px);
            color: white;
        }

        .youtube-icon {
            width: 20px;
            height: 14px;
            background: white;
            border-radius: 3px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .youtube-icon::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 6px solid #ff0000;
            border-top: 4px solid transparent;
            border-bottom: 4px solid transparent;
            margin-left: 2px;
        }

        .cards-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
        }

        .cards-container {
            display: flex;
            transition: transform 0.3s ease-in-out;
        }

        .video-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin: 0 15px;
            position: relative;
            cursor: pointer;
        }

        .video-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .video-preview {
            position: relative;
            width: 100%;
            height: 200px;
            background: #f0f0f0;
            overflow: hidden;
        }

        .video-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .play-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .video-card:hover .play-overlay {
            opacity: 1;
        }

        .play-button {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .play-button:hover {
            transform: scale(1.1);
            background: white;
        }

        .play-icon {
            width: 0;
            height: 0;
            border-left: 20px solid #667eea;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
            margin-left: 5px;
        }

        .card-content {
            padding: 15px;
            text-align: center;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            line-height: 1.4;
        }

        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .nav-btn1 {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn1:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .nav-btn1:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .nav-arrow {
            font-size: 1.2rem;
        }

        .indicators {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .indicator.active {
            background: #667eea;
            transform: scale(1.2);
        }

        /* Desktop styles - 3 cards horizontally */
        @media (min-width: 768px) {
            .video-card {
                flex: 0 0 calc(33.333% - 30px);
            }
        }

        /* Mobile styles - 1 card */
        @media (max-width: 767px) {
            .video-card {
                flex: 0 0 calc(100% - 30px);
            }
            
            .container {
                padding: 20px 15px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .nav-btn1 {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kurikirana ubutumwa</h1>
        </div>

        <!-- Video Display Area -->
        <div class="video-display" id="videoDisplay">
            <div class="youtube-video">
                <iframe id="youtubeFrame" src="" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="video-info">
                <div class="video-title" id="displayVideoTitle"></div>
                <div class="video-buttons">
                    <button class="close-video" onclick="closeVideo()">Close Video</button>
                    <a class="youtube-btn" id="youtubeLink" target="_blank">
                        <div class="youtube-icon"></div>
                        Watch on YouTube
                    </a>
                </div>
            </div>
        </div>

        <div class="cards-wrapper">
            <div class="cards-container" id="cardsContainer">
                <!-- Video cards will be generated by JavaScript -->
            </div>
        </div>

        <div class="nav-buttons">
            <button class="nav-btn1" id="prevBtn1">
                <span class="nav-arrow">←</span>
            </button>
            <button class="nav-btn1" id="nextBtn1">
                <span class="nav-arrow">→</span>
            </button>
        </div>

        <div class="indicators" id="indicators">
            <!-- Indicators will be generated by JavaScript -->
        </div>
    </div>

    <script>
        // Video data array with YouTube links
        const videos = [
            {
                id: 1,
                title: "Hari Umunsi by Elayono Children",
                youtubeId: "jdRoWYFBJdk"
            },
            {
                id: 2,
                title: "Turengere Abana by Elayono Children",
                youtubeId: "3aFeOOHgGuw"
            },
            {
                id: 3,
                title: "UMUNSI WA 4, TALIKI 11.03.2025: AMAVUNA ABERA KURI ELAYONO AYOBOWE NA HABARUREMA Valens.",
                youtubeId: "TU0SwLWDN7Q"
            },
            {
                id: 4,
                title: "UMUNSI WA 3, TALIKI 10.03.2025: AMAVUNA ABERA KURI ELAYONO AYOBOWE NA HABARUREMA Valens",
                youtubeId: "Ea5vldD6Vnk"
            },
            {
                id: 5,
                title: "UMUNSI WA 2, TALIKI 09.03.2025: AMAVUNA ABERA KURI ELAYONO AYOBOWE NA HABARUREMA Valens",
                youtubeId: "KSqr4E71vuI"
            },
            {
                id: 6,
                title: "GUTANGIZA AMATERANIRO Y'IVUGABUTUMWA (AMAVUNA) KURI ELAYONO AYOBOWE NA HABARUREMA Valens",
                youtubeId: "uFm2gPq3RvU"
            },
            {
                id: 7,
                title: "GAHUNDA YO KURAMYA KU ISABATO TALIKI 08.03.2025",
                youtubeId: "S73a_WPqpXo"
            },
            {
                id: 8,
                title: "GAHUNDA YO GUTANGIRA ISABATO Kuwa 07.03.2025",
                youtubeId: "9hM7SQWzJ-w"
            }
        ];

        let currentIndex = 0;
        const cardsPerPage = window.innerWidth >= 768 ? 3 : 1;
        const maxIndex = Math.max(0, videos.length - cardsPerPage);

        // Create video card HTML with thumbnail
        function createVideoCard(video) {
            const thumbnailUrl = `https://img.youtube.com/vi/${video.youtubeId}/maxresdefault.jpg`;
            
            return `
                <div class="video-card" data-video-id="${video.id}" onclick="playVideo('${video.youtubeId}', '${video.title}')">
                    <div class="video-preview">
                        <img class="video-thumbnail" src="${thumbnailUrl}" alt="${video.title}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIwIiBoZWlnaHQ9IjE4MCIgdmlld0JveD0iMCAwIDMyMCAxODAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjMyMCIgaGVpZ2h0PSIxODAiIGZpbGw9IiNmMGYwZjAiLz48cGF0aCBkPSJNMTMwIDYwTDE5MCA5MEwxMzAgMTIwVjYwWiIgZmlsbD0iIzY2N2VlYSIvPjx0ZXh0IHg9IjE2MCIgeT0iMTUwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjOTk5IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiPlZpZGVvIFByZXZpZXc8L3RleHQ+PC9zdmc+'">
                        <div class="play-overlay">
                            <div class="play-button">
                                <div class="play-icon"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-title">${video.title}</div>
                    </div>
                </div>
            `;
        }

        // Play YouTube video
        function playVideo(youtubeId, title) {
            const videoDisplay = document.getElementById('videoDisplay');
            const youtubeFrame = document.getElementById('youtubeFrame');
            const displayVideoTitle = document.getElementById('displayVideoTitle');
            const youtubeLink = document.getElementById('youtubeLink');
            
            // Set YouTube embed URL
            youtubeFrame.src = `https://www.youtube.com/embed/${youtubeId}?autoplay=1`;
            displayVideoTitle.textContent = title;
            
            // Set YouTube link
            youtubeLink.href = `https://www.youtube.com/watch?v=${youtubeId}`;
            
            // Show video display
            videoDisplay.classList.add('active');
            
            // Scroll to video
            videoDisplay.scrollIntoView({ behavior: 'smooth' });
        }

        // Close video
        function closeVideo() {
            const videoDisplay = document.getElementById('videoDisplay');
            const youtubeFrame = document.getElementById('youtubeFrame');
            
            // Hide video display
            videoDisplay.classList.remove('active');
            
            // Stop video by clearing src
            youtubeFrame.src = '';
        }

        // Render cards
        function renderCards() {
            const container = document.getElementById('cardsContainer');
            container.innerHTML = videos.map(createVideoCard).join('');
            updateCardPosition();
            updateNavigationButtons();
            updateIndicators();
        }

        // Update card position
        function updateCardPosition() {
            const container = document.getElementById('cardsContainer');
            const cardWidth = window.innerWidth >= 768 ? 33.333 : 100;
            const translateX = -(currentIndex * cardWidth);
            container.style.transform = `translateX(${translateX}%)`;
        }

        // Update navigation buttons
        function updateNavigationButtons() {
            const prevBtn1 = document.getElementById('prevBtn1');
            const nextBtn1 = document.getElementById('nextBtn1');
            
            prevBtn1.disabled = currentIndex === 0;
            nextBtn1.disabled = currentIndex >= maxIndex;
        }

        // Create and update indicators
        function updateIndicators() {
            const indicatorsContainer = document.getElementById('indicators');
            const totalPages = Math.ceil(videos.length / cardsPerPage);
            const currentPage = Math.floor(currentIndex / cardsPerPage);
            
            indicatorsContainer.innerHTML = '';
            for (let i = 0; i < totalPages; i++) {
                const indicator = document.createElement('div');
                indicator.className = `indicator ${i === currentPage ? 'active' : ''}`;
                indicator.addEventListener('click', () => goToPage(i));
                indicatorsContainer.appendChild(indicator);
            }
        }

        // Navigation functions
        function goToPrevious() {
            if (currentIndex > 0) {
                currentIndex = Math.max(0, currentIndex - cardsPerPage);
                updateCardPosition();
                updateNavigationButtons();
                updateIndicators();
            }
        }

        function goToNext() {
            if (currentIndex < maxIndex) {
                currentIndex = Math.min(maxIndex, currentIndex + cardsPerPage);
                updateCardPosition();
                updateNavigationButtons();
                updateIndicators();
            }
        }

        function goToPage(pageIndex) {
            currentIndex = pageIndex * cardsPerPage;
            if (currentIndex > maxIndex) currentIndex = maxIndex;
            updateCardPosition();
            updateNavigationButtons();
            updateIndicators();
        }

        // Event listeners
        document.getElementById('prevBtn1').addEventListener('click', goToPrevious);
        document.getElementById('nextBtn1').addEventListener('click', goToNext);

        // Handle window resize
        window.addEventListener('resize', () => {
            const newCardsPerPage = window.innerWidth >= 768 ? 3 : 1;
            if (newCardsPerPage !== cardsPerPage) {
                location.reload(); // Simple way to handle responsive changes
            }
        });

        // Initialize
        renderCards();
    </script>
</body>
</html>