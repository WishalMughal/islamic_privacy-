<?php
include "db.php";

$sql = "SELECT * FROM privacy_policy ORDER BY updated_at DESC LIMIT 1";
$result = $conn->query($sql);
$row = $result ? $result->fetch_assoc() : null;

$title = $row['title'] ?? "Privacy Policy";
$content = $row['content'] ?? "";
$updated = $row['updated_at'] ?? date("Y-m-d");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($title); ?></title>

<style>
body{
  margin:0;
  font-family: 'Segoe UI', sans-serif;
  background:#f3f7f6;
  color:#222;
}

/* HEADER */
.header{
  background: linear-gradient(135deg,#0D8B6F,#1fbf9a);
  color:white;
  padding:70px 20px;
  text-align:center;
}

.header h1{
  font-size:42px;
  margin-bottom:10px;
}

.header p{
  opacity:0.9;
}

/* CONTAINER */
.container{
  max-width:1000px;
  margin:-50px auto 40px;
  padding:0 20px;
}

/* CARD */
.card{
  background:white;
  padding:35px;
  border-radius:20px;
  box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* META */
.meta{
  display:flex;
  justify-content:space-between;
  margin-bottom:25px;
  border-bottom:1px solid #eee;
  padding-bottom:15px;
}

.badge{
  background:#e6faf5;
  color:#0D8B6F;
  padding:6px 12px;
  border-radius:20px;
  font-size:14px;
}

.updated{
  font-size:14px;
  color:#777;
}

/* SECTIONS */
.section{
  margin-bottom:25px;
}

.section h2{
  color:#0D8B6F;
  margin-bottom:10px;
}

.section p{
  line-height:1.7;
  color:#444;
}

/* FOOTER */
.footer{
  text-align:center;
  padding:20px;
  color:#777;
}

/* MOBILE */
@media(max-width:768px){
  .header h1{ font-size:30px; }
  .card{ padding:20px; }
}
</style>
</head>
<body>

<div class="header">
  <h1>Privacy Policy</h1>
  <p>Islamic Academy App - Your Privacy Matters</p>
</div>

<div class="container">
  <div class="card">

    <div class="meta">
      <span class="badge">Secure & Trusted</span>
      <span class="updated">
        Updated: <?php echo date("d M Y", strtotime($updated)); ?>
      </span>
    </div>

    <!-- SECTION 1 -->
    <div class="section">
      <h2>1. Introduction</h2>
      <p>
        Islamic Academy App respects your privacy. This Privacy Policy explains
        how we collect, use, and protect your information when you use our application.
      </p>
    </div>

    <!-- SECTION 2 -->
    <div class="section">
      <h2>2. Information We Collect</h2>
      <p>
        We collect minimal information to improve your experience:
        <br><br>
        • Location (for Qibla direction)<br>
        • Basic user data (for login system)<br>
        • Device information for performance improvement
      </p>
    </div>

    <!-- SECTION 3 -->
    <div class="section">
      <h2>3. How We Use Your Data</h2>
      <p>
        Your data is used only to:
        <br><br>
        • Provide app features (Qibla, Namaz timing)<br>
        • Improve performance<br>
        • Ensure secure login access
      </p>
    </div>

    <!-- SECTION 4 -->
    <div class="section">
      <h2>4. Data Security</h2>
      <p>
        We implement strong security measures to protect your data.
        Your information is never sold or shared with third parties.
      </p>
    </div>

    <!-- SECTION 5 -->
    <div class="section">
      <h2>5. Third Party Services</h2>
      <p>
        The app may use trusted third-party services such as maps or YouTube APIs.
        These services may collect limited data as per their own privacy policies.
      </p>
    </div>

    <!-- SECTION 6 -->
    <div class="section">
      <h2>6. User Rights</h2>
      <p>
        You have the right to:
        <br><br>
        • Access your data<br>
        • Request deletion<br>
        • Stop using the app anytime
      </p>
    </div>

    <!-- SECTION 7 -->
    <div class="section">
      <h2>7. Changes to This Policy</h2>
      <p>
        We may update this Privacy Policy from time to time.
        Updates will be reflected on this page.
      </p>
    </div>

    <!-- SECTION 8 -->
    <div class="section">
      <h2>8. Contact Us</h2>
      <p>
        If you have any questions, contact us at:
        <br><br>
        📧 support@islamicacademy.com
      </p>
    </div>

  </div>
</div>

<div class="footer">
  © <?php echo date("Y"); ?> Islamic Academy App. All Rights Reserved.
</div>

</body>
</html>