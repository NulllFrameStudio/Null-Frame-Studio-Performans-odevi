<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Otomatik Sayı Analizi & Çarpım Tablosu Analizi</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-inner">
            <img src="images/NFS.png" alt="Logo" width="30" height="24">
            <h1 class="brand-title">Otomatik Sayı Analizi & Çarpım Tablosu Analizi</h1>
        </div>
    </nav>

    <main class="products">

        <?php
        // Başlangıç sayısı tanımlanır.
        $sayi = 0;

        // Formdan gönderilen sayı kontrol edilir.
        if (isset($_POST['sayi'])) {
            $sayi = filter_var($_POST['sayi'], FILTER_VALIDATE_INT);
        }
        ?>

        <section class="card">
            <form method="post">
                <label for="sayi">Bir sayı girin:</label>

                <input
                    type="number" id="sayi" name="sayi"
                    value="<?= htmlspecialchars((string)($sayi === false ? 0 : $sayi), ENT_QUOTES, 'UTF-8') ?>"
                    step="1" required>
                <button type="submit">Gönder</button>
            </form>
        </section>

        <?php
        // Girilen değerin geçerli bir tam sayı olup olmadığı kontrol edilir.
        if ($sayi === false) {
            echo "<p>Lütfen geçerli bir tam sayı giriniz.</p>";
        } else {

            // Sayı analizinin gösterileceği tablo oluşturulur.
            echo "<table border='1'>";

            // Tek / Çift Kontrolü
            echo "<tr>";
            echo "<td>";

            if ($sayi % 2 == 0) {
                // Sayının 2'ye bölümünden kalan 0 ise sayımız çifttir.
                echo "Girdide bulunan $sayi sayısı çifttir.";
            } else {
                // Kalan 0 değilse sayımız tektir.
                echo "Girdide bulunan $sayi sayısı tektir.";
            }

            echo "</td>";
            echo "</tr>";

            // Pozitif / Negatif / Sıfır Kontrolü
            echo "<tr>";
            echo "<td>";

            if ($sayi > 0) {
                // Sayı sıfırdan büyükse pozitiftir.
                echo "Girdide bulunan $sayi sayısı pozitif bir sayıdır.";
            } elseif ($sayi < 0) {
                // Sayı sıfırdan küçükse negatiftir.
                echo "Girdide bulunan $sayi sayısı negatif bir sayıdır.";
            } else {
                // Sayı pozitif veya negatif değilse sıfırdır.
                echo "Girdide bulunan sayı sıfırdır.";
            }

            echo "</td>";
            echo "</tr>";
            echo "</table>";

            // Çarpım Tablosu Oluşturma
            echo "<table border='1'>";

            // Döngü 1'den 10'a kadar çalışır.
            for ($a = 1; $a <= 10; $a++) {

                echo "<tr>";
                echo "<td>";

                // Girilen sayı ile döngü sayacı çarpılır.
                echo "$a x $sayi = " . ($a * $sayi);

                echo "</td>";
                echo "</tr>";
            }

            echo "</table>";
        }
        ?>

    </main>

    <footer class="site-footer">
        <p>
            NullFrameStudioGithubPage:
            <a href="https://nulllframestudio.github.io/nfs/">
                Null Frame Studio / Efe Koç
            </a>
        </p>
        <p>This template was created by Efe Koç for Null Frame Studio® 2025.</p>
    </footer>

</body>
</html>