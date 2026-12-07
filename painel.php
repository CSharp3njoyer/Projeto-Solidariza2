<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fofura Canina</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            font-family: Arial, sans-serif;
        }

        main {
            width: min(900px, 92%);
            text-align: center;
        }

        h1 {
            margin: 0 0 24px;
            color: #563d2d;
            font-size: clamp(2rem, 6vw, 4.5rem);
        }

        .dogs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .dogs img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(86, 61, 45, 0.25);
        }

        @media (max-width: 700px) {
            .dogs {
                grid-template-columns: 1fr;
            }

            .dogs img {
                height: 220px;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>Copiei 30kg de codigo!</h1>

        <div class="dogs">
            <img src="./assets/img/imagem.png" alt="Cachorro feliz">
            <img src="./assets/img/imagem.png" alt="Cachorro brincando">
            <img src="./assets/img/imagem.png" alt="Cachorro fofo">
        </div>
    </main>
</body>
</html>
