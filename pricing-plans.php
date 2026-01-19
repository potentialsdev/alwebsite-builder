<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?auth_required=true');
    exit();
}

require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Choose Your Plan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      margin: 0;
      padding: 0;
    }
    .pricing-section {
      text-align: center;
      padding: 60px 20px;
    }
    .pricing-section h2 {
      font-size: 32px;
      margin-bottom: 40px;
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
    }
    .plans {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      margin-top: 40px;
    }
    .plan {
      background: #1a1a2b;
      padding: 30px;
      border-radius: 16px;
      width: 260px;
      text-align: center;
      box-shadow: 0 6px 20px rgba(0,0,0,0.4);
      transition: transform 0.3s;
    }
    .plan:hover {
      transform: translateY(-10px);
    }
    .plan h3 {
      font-size: 24px;
      margin-bottom: 10px;
    }
    .plan p {
      font-size: 16px;
      color: #ccc;
      margin-bottom: 10px;
    }
    .plan strong {
      font-size: 22px;
      display: block;
      margin-bottom: 20px;
      color: #00fff7;
    }
    button {
      padding: 10px 20px;
      border: none;
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      color: white;
      font-weight: bold;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    button:hover {
      opacity: 0.8;
    }
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="pricing-section">
    <h2>Affordable Website Builder Plans for Startups</h2>
    <p>View transparent pricing for AI web builder and SEO tools.<br> Plans include hosting, templates, and expert support.</p>
    <div class="plans">
      <?php
      $plans = [
        ['title' => 'Starter', 'websites' => 10, 'price' => 1000],
        ['title' => 'Pro', 'websites' => 25, 'price' => 2500],
        ['title' => 'Enterprise', 'websites' => 50, 'price' => 5000],
      ];

      foreach ($plans as $plan):
      ?>
      <div class="plan">
        <h3><?= $plan['title'] ?></h3>
        <p><?= $plan['websites'] ?> Websites</p>
        <strong>$<?= number_format($plan['price']) ?></strong>
        <button onclick="redirectToPayment('<?= $plan['title'] ?>', '<?= $plan['price'] ?>')">Choose Plan</button>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php include 'includes/footer.php'; ?>

  <script>
    function redirectToPayment(plan, price) {
      const form = document.createElement("form");
      form.method = "POST";
      form.action = "process-payment.php";

      const planInput = document.createElement("input");
      planInput.type = "hidden";
      planInput.name = "plan";
      planInput.value = plan;

      const priceInput = document.createElement("input");
      priceInput.type = "hidden";
      priceInput.name = "price";
      priceInput.value = price;

      form.appendChild(planInput);
      form.appendChild(priceInput);

      document.body.appendChild(form);
      form.submit();
    }
  </script>

</body>
</html>
