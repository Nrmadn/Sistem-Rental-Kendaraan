<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Review dan Rating - Rental Kendaraan</title>
    <style>
        /* General Layout */
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
        }

        header h1 {
            font-size: 32px;
            color: #00695c;
            text-align: center;
            margin-bottom: 10px;
        }

        header p {
            font-size: 16px;
            color: #666;
            text-align: center;
            margin-bottom: 30px;
        }

        .review-form h2 {
            color: #00796b;
            text-align: center;
            margin-bottom: 15px;
        }

        /* Star Rating */
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            margin-bottom: 20px;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating input[type="radio"]:checked~label {
            color: #f39c12;
        }

        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #f39c12;
        }

        /* Form Elements */
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #b2dfdb;
            border-radius: 10px;
            background-color: #f9f9f9;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        textarea:focus {
            border-color: #00796b;
            box-shadow: 0 0 8px rgba(0, 150, 136, 0.3);
        }

        input[type="submit"] {
            background-color: #009688;
            color: white;
            font-size: 18px;
            padding: 12px 0;
            width: 100%;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #00796b;
        }

        /* Review List */
        .reviews {
            margin-top: 40px;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .review-item {
            background: #f1f8e9;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .review-rating {
            color: #f39c12;
        }

        .review-date {
            font-size: 14px;
            color: #666;
        }

        .review-text {
            font-size: 16px;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>💬 Berikan Review dan Rating</h1>
            <p>Berikan ulasan Anda mengenai pengalaman rental kendaraan kami!</p>
        </header>

        <div class="review-form">
            <h2>🔶 Berikan Rating dan Review Anda</h2>
            <form action="simpan_review.php" method="POST">
                <!-- Ambil id_pemesanan dari URL dan kirim ke simpan_review.php -->
                <input type="hidden" name="id_pemesanan" value="<?= htmlspecialchars($_GET['id_pemesanan'] ?? '') ?>">

                <div class="rating">
                    <label for="rating">Rating (1-5):</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" required />
                        <label for="star5" class="star">&#9733;</label>
                        <input type="radio" id="star4" name="rating" value="4" />
                        <label for="star4" class="star">&#9733;</label>
                        <input type="radio" id="star3" name="rating" value="3" />
                        <label for="star3" class="star">&#9733;</label>
                        <input type="radio" id="star2" name="rating" value="2" />
                        <label for="star2" class="star">&#9733;</label>
                        <input type="radio" id="star1" name="rating" value="1" />
                        <label for="star1" class="star">&#9733;</label>
                    </div>

                </div>

                <div class="form-group">
                    <label for="review">Komentar Anda:</label>
                    <textarea id="review" name="review" rows="4" required maxlength="500"
                        placeholder="Tulis review Anda (maksimal 500 karakter)"></textarea>
                </div>

                <div class="form-group">
                    <input type="submit" value="Kirim Review" />
                </div>
            </form>
        </div>

        <div class="reviews">
            <h2>⭐ Ulasan Pelanggan</h2>
            <div class="review-list">
                <!-- Example review -->
                <div class="review-item">
                    <div class="review-header">
                        <span class="review-rating">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                        <span class="review-date">12 Mei 2025</span>
                    </div>
                    <p class="review-text">Kendaraan sangat baik, pelayanan cepat dan responsif. Akan kembali lagi!</p>
                </div>
                <!-- Add more reviews here -->
            </div>
        </div>
    </div>
</body>

</html>