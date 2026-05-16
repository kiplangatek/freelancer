<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Verification</title>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

		body {
			font-family: 'Inter', sans-serif;
			background: #eef1f7;
			margin: 0;
			padding: 0;
		}

		.container {
			max-width: 600px;
			margin: 40px auto;
			background: #ffffff;
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
		}

		.header {
			background: linear-gradient(135deg, #4f46e5, #6d28d9);
			color: #fff;
			padding: 40px 20px;
			text-align: center;
		}

		.header svg {
			width: 70px;
			height: 70px;
			margin-bottom: 15px;
			filter: drop-shadow(0 3px 6px rgba(0,0,0,0.2));
		}

		.header h1 {
			font-size: 28px;
			margin: 0;
			font-weight: 700;
			letter-spacing: -0.5px;
		}

		.content {
			padding: 40px 30px;
			text-align: center;
			color: #333;
		}

		.content p {
			font-size: 1.1rem;
			line-height: 1.7;
			margin-bottom: 20px;
		}

		.highlight-box {
			background: #f9f9ff;
			padding: 18px;
			border-radius: 12px;
			font-size: 1rem;
			font-weight: 600;
			color: #4f46e5;
			margin: 20px auto;
			display: inline-block;
			border: 1px solid #e0e0ff;
		}

		.footer {
			text-align: center;
			padding: 25px 10px;
			background-color: #fafafa;
			border-top: 1px solid #eee;
		}

		.footer p {
			margin: 0;
			font-size: 0.95rem;
			color: #666;
		}

		.footer img {
			width: 110px;
			margin-top: 10px;
			opacity: 0.85;
		}
	</style>
</head>

<body>

<div class="container">

	<!-- HEADER -->
	<div class="header">
		<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
			      d="M5 13l4 4L19 7"/>
		</svg>
		<h1>You're Verified! 🎉</h1>
	</div>

	<!-- CONTENT -->
	<div class="content">
		<p>Hey <strong>{{ $name }}</strong>,</p>
		<p>Great news! Your account has just been verified 🚀</p>

		<div class="highlight-box">
			Verification Successful ✔
		</div>

		<p>You now have full access to all premium features, services, and exclusive tools available on our platform.</p>
		<p>We’re excited to have you fully onboard. Your journey just got even better!</p>
	</div>

	<!-- FOOTER -->
	<div class="footer">
		<p>Thanks for choosing us.</p>
		<img src="https://github.com/vybekid1/fcs/blob/main/assets/images/logo.png?raw=true" alt="Company Logo">
	</div>

</div>

</body>

</html>
