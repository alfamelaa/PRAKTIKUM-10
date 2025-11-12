<html>
    <head>
        <title>Mencari Bilangan Terbesar dari 3 Bilangan</title>
    </head>
    <body>
        <h1>Mencari Bilangan Terbesar dari 3 Bilangan</h1>

        <?php
        $bil1 = $_POST['bil1']; // membaca input bilangan pertama
        $bil2 = $_POST['bil2']; // membaca input bilangan kedua
        $bil3 = $_POST['bil3']; // membaca input bilangan ketiga

        // cara ke - 1
        // idenya adalah mencari bilangan x yang terbesar dari bil 1 dan bil2. lalu x dibandingkan dengan
        // bilangan ke-3. Jika x > dari bil 3, maka x adalah max dari semua bilangan. Jika tidak, maka bil 3 sbg max nya.

        if ($bil1 > $bil2) {
            $max = $bil1;
        } else {
            $max = $bil2;
        }

        if ($bil3 > $max) {
            $maxSemetara = $bil3;
        } else {
            $maxSemetara = $max;
        }

        echo "<p>Nilai maksimum dari $bil1, $bil2, dan $bil3 adalah: $maxSemetara</p>";

        // cara ke - 2
        // idenya adalah langsung membandingkan masing-masing bilangan dengan bilangan yang lain.
        // misal: jika bil 1 > bil 2 dan bil 1 > bil 3, maka max adalah bil 1.

        if ($bil1 > $bil2) {
            if ($bil1 > $bil3) {
                $maxAkhir = $bil1;
            } else {
                $maxAkhir = $bil3;
            }
        } else {
            if ($bil2 > $bil3) {
                $maxAkhir = $bil2;
            } else {
                $maxAkhir = $bil3;
            }
        }

        echo "<p>Nilai maksimum dari $bil1, $bil2, dan $bil3 adalah: $maxAkhir</p>";

        // cara ke - 3
        // idenya hampir sama dengan cara ke-1, tapi tidak dengan mencari max sementara.

        if ($bil1 > $bil2) {
            if ($bil1 > $bil3) {
                $maxAkhir = $bil1;
            } else {
                $maxAkhir = $bil3;
            }
        } else {
            if ($bil2 > $bil3) {
                $maxAkhir = $bil2;
            } else {
                $maxAkhir = $bil3;
            }
        }

        echo "<p>Nilai maksimum dari $bil1, $bil2, dan $bil3 adalah: $maxAkhir</p>";
        ?>
    </body>
</html>
