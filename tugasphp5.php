<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tugas Latihan php5</title>
  <style>
    body   { text-align: center; font-family: "Trebuchet MS", serif; }
    h1,h2  { margin-bottom: 0; }
    hr     { width: 80%; }
    form   { margin-top: 2rem; }
    canvas { margin: 1.4rem; }
    p      { margin:0.1rem }
    .result {
      margin: 1rem auto; 
      padding: 0.25rem 0.25rem 1rem 0.25rem;
      background-color: ghostwhite;
      width: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
  </style>
</head>
<body>
  <h1>Mencari Nilai Luas segitiga</h1>
  <hr>
  <form action="" method="post">
    <div>
      Alas segitiga:
       <input type="text" name="alas" size="1">
      Tinggi segitiga:
       <input type="text" name="tinggi" size="1">
      <input type="submit" name="submit">
    </div>
  </form>
   
    <?php
      if (isset($_POST['submit'])) {
        $alas = $_POST['alas'];
        $tinggi = $_POST['tinggi'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
        echo "<span>(alas: $alas, tinggi: $tinggi)</span>";
    ?>
        <canvas id="myCanvas1" width="100px" height="100px"></canvas>
        <script>
          var c = document.getElementById("myCanvas1");
          var ctx = c.getContext("2d");
          ctx.beginPath();
          ctx.moveTo(100,100);
          ctx.lineTo(0,100);
          ctx.lineTo(0,0);
          ctx.closePath();
          ctx.stroke();
        </script> 
    <?php
        $sisi_miring = sqrt(($alas * $alas) + ($tinggi * $tinggi));
        $keliling_segitiga = $alas + $tinggi + $sisi_miring;
        $luas_segitiga = 1/2 * $alas * $tinggi;
 
        echo "<p>Sisi miring segitiga = ". round($sisi_miring,2) ." </p>";
        echo "<p>Keliling segitiga = ".round($keliling_segitiga,2)."</p>";
        echo "<p>Luas segitiga = ". round($luas_segitiga,2) ."</p>";
        echo "</div>";
      }
    ?>
</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latihan Soal Algoritma Bahasa PHP</title>
  <style>
    body   { text-align: center; font-family: "Trebuchet MS", serif; }
    h1,h2  { margin-bottom: 0; }
    hr     { width: 80%; }
    form   { margin-top: 2rem; }
    canvas { margin: 1.4rem; }
    p      { margin:0.1rem }
    .result {
      margin: 1rem auto; 
      padding: 0.25rem 0.25rem 1rem 0.25rem;
      background-color: ghostwhite;
      width: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
  </style>
</head>
<body>
  <h1>Keliling dan Luas Lingkaran</h1>
  <hr>
  <form action="" method="post">
    <div>
      Jari-jari lingkaran: <input type="text" name="jari2" size="1">
      <input type="submit" name="submit">
    </div>
  </form>
   
    <?php
      if (isset($_POST['submit'])) {
        $jari2 = $_POST['jari2'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
        echo "<span>(jari-jari: $jari2)</span>";
    ?>
        <canvas id="myCanvas2" width="100px" height="100px"></canvas>
        <script>
          var c = document.getElementById("myCanvas2");
          var ctx = c.getContext("2d");
          ctx.beginPath();
          ctx.arc(50, 50, 49, 0, 2 * Math.PI);
          ctx.stroke();
        </script> 
    <?php
       $keliling_lingkaran = 22/7 * 2 * $jari2;
       $luas_lingkaran = 22/7 * $jari2 * $jari2;
 
       echo "<p>Keliling lingkaran = ".round($keliling_lingkaran,2)."</p>";
       echo "<p>Luas lingkaran = ". round($luas_lingkaran,2) ."</p>";
 
       echo "</div>";
      }
    ?>
   
</body>
</html>

<h1>Mencari Volume Tabung</h1>
  <hr>
  <form action="" method="post">
    <div>
      Jari-jari: <input type="text" name="jari_jari1" size="1">
      Jari-jari tinggi: <input type="text" name="tinggij" size="1">
      <input type="submit" name="submit3">
    </div>

  </form>
   <?php
      if (isset($_POST['submit3'])) {
        $jari_jari1 = $_POST['jari_jari1'];
        $tinggij = $_POST['tinggij'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
          echo "<span> jari jari: $jari_jari1, tinggi: $tinggij </span>";
          
    ?>
    <canvas id="myCanvas2" width="400" height="200"></canvas>

<script>
  const canvas = document.getElementById('myCanvas2');
  const ctx = canvas.getContext('2d');


  function drawCylinder(x, y, radius, height, color) {
   
    ctx.beginPath();
    ctx.ellipse(x, y + height / 2, radius, radius / 3, 0, 0, Math.PI); // Elips atas
    ctx.fillStyle = color;
    ctx.fill();
    ctx.stroke();

    ctx.beginPath();
    ctx.ellipse(x, y - height / 2, radius, radius / 3, 0, 0, Math.PI); // Elips bawah (dibuat terbalik)
    ctx.fill();
    ctx.stroke();

  
    ctx.beginPath();
    ctx.moveTo(x - radius, y + height / 2);
    ctx.lineTo(x - radius, y - height / 2);
    ctx.moveTo(x + radius, y + height / 2);
    ctx.lineTo(x + radius, y - height / 2);
    ctx.stroke();
  }


  drawCylinder(200, 100, 50, 100, 'gren');
</script>
   <?php
       $volume = $phi = 3.14 * pow($jari_jari1, 2) * $tinggij;
 
       echo "<p>jari jari = ".round($jari_jari1,2)."</p>";
       echo "<p>tinggi = ". round($tinggij,2) ."</p>";
       echo "<p>volume tabung= ". round($volume,2) ."</p>";
       echo "</div>";
      }
    ?>
        
<?php
    echo "<hr>";
$luas = 10.25;
$keliling = 15.75;
$luas = 10.25;
$volume = 15.75;

echo "Luas Segitiga: $luas <br>";
echo "Keliling Segitiga: $keliling <br>";
echo "Luas Lingkaran: $luas <br>";
echo "Volume Tabung: $volume <br>";
echo "<hr>";

echo "2 ";
echo "3 ";
echo "5 ";
echo "7 ";
echo "11 ";
echo "13 ";
echo "17 ";
echo "19 ";
echo "23 ";
echo "29 ";
echo "31 ";
echo "37 ";
echo "41 ";
echo "43 ";
echo "47 ";
echo "53 ";
echo "59 ";
echo "61 ";
echo "67 ";
echo "71 ";
echo "<hr>";

echo "0 ";
echo "1 ";
echo "1 ";
echo "2 ";
echo "3 ";
echo "5 ";
echo "8 ";
echo "13 ";
echo "21 ";
echo "34 ";
echo "55 ";
echo "89 ";
echo "144 ";
echo "233 ";
echo "377 ";
echo "610 ";
echo "987 ";
echo "1597 ";
echo "2584 ";
echo "4181 ";
?>
