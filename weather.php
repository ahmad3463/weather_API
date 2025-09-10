<?php
$status = "";
if(isset($_POST['submit'])){
  $city = $_POST['city'];
  $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=94a408cc1bc0179ba339a793fcb79e47";
  
  $ch = curl_init();
  curl_setopt($ch , CURLOPT_URL , $url);
  curl_setopt($ch , CURLOPT_RETURNTRANSFER , true);
  $result = curl_exec($ch);
  curl_close($ch);
  $result = json_decode($result , true);
  if($result['cod'] == "200"){

    $status = "yes";
  }else{
    $msg = $result['message'];
  }
}

  ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Weather App</title>
  <style>
   body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      padding: 20px;
    }

    /* Search container */
    .search-container {
      margin-bottom: 25px;
      width: 100%;
      max-width: 380px;
    }

    .search-bar {
      display: flex;
      width: 100%;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .search-bar input {
      flex: 1;
      padding: 12px;
      border: none;
      outline: none;
      font-size: 15px;
    }

    .search-bar button {
      padding: 12px 20px;
      border: none;
      background: #4a90e2;
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .search-bar button:hover {
      background: #357ab7;
    }

    /* Weather card */
    .weather-card {
      background: rgba(255, 255, 255, 0.18);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 25px;
      width: 350px;
      text-align: center;
      color: #fff;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .weather-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    }

    .weather-card h2 {
      margin: 0;
      font-size: 26px;
      font-weight: 700;
    }

    .icon img {
      width: 100px;
      height: 100px;
    }

    .temp {
      font-size: 42px;
      font-weight: 700;
      margin: 10px 0;
    }

    .desc {
      font-size: 18px;
      text-transform: capitalize;
      margin-bottom: 20px;
    }

    .weather-details {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    .weather-details div {
      background: rgba(255, 255, 255, 0.2);
      padding: 12px;
      border-radius: 15px;
      backdrop-filter: blur(10px);
    }

    .weather-details p {
      margin: 5px 0;
      font-size: 14px;
    }

    .weather-details p:first-child {
      font-weight: 600;
      font-size: 15px;
    }
  </style>
</head>
<body>

<!-- Search Bar -->
<div class="search-container">
  <form action="" method="POST" class="search-bar">
    <input type="text" name="city" placeholder="Enter city name...">
    <button type="submit" name="submit">Search</button>
  </form>
</div>

<!-- Weather Card -->
<div class="weather-card">
  <?php if ($status === "yes") : ?>
    <h2><?= $result['name'] ?></h2>
    <div class="icon">
      <img src="https://openweathermap.org/img/wn/<?= $result['weather'][0]['icon'] ?>@2x.png" alt="">
    </div>
    <div class="temp"><?= round($result['main']['temp'] - 273.15) ?>°C</div>
    <div class="desc"><?= ucfirst($result['weather'][0]['description']) ?></div>
    <div class="weather-details">
      <div>
        <p>Humidity</p>
        <p><?= $result['main']['humidity'] ?>%</p>
      </div>
      <div>
        <p>Wind</p>
        <p><?= round($result['wind']['speed']) ?> km/h</p>
      </div>
      <div>
        <p>Pressure</p>
        <p><?= $result['main']['pressure'] ?> hPa</p>
      </div>
    </div>
  <?php else: ?>
    <p style="color:white;opacity:0.8;"><?= $msg ?></p>
  <?php endif; ?>
</div>

</body>
</html>
