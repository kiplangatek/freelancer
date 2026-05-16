<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Create Your First Service</title>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

		body {
			font-family: 'Inter', sans-serif;
			background-color: #f4f6f8;
			margin: 0;
			padding: 0;
			color: #333;
		}

		.container {
			max-width: 640px;
			margin: 40px auto;
			padding: 0;
			background-color: #ffffff;
			border-radius: 12px;
			box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
			overflow: hidden;
		}

		.header {
			background: linear-gradient(135deg, #3490dc, #6574cd);
			text-align: center;
			padding: 30px 20px;
		}

		.header img {
			height: 55px;
		}

		.content {
			padding: 30px;
			text-align: center;
		}

		.content h1 {
			font-size: 26px;
			margin-bottom: 16px;
			color: #2c3e50;
			font-weight: 700;
		}

		.content p {
			font-size: 15px;
			margin-bottom: 18px;
			line-height: 1.6;
			color: #555;
		}

		.btn {
			display: inline-block;
			padding: 14px 28px;
			background-color: #3490dc;
			color: #ffffff;
			text-decoration: none;
			border-radius: 8px;
			font-weight: 600;
			font-size: 15px;
			transition: background-color 0.3s ease;
		}

		.btn:hover {
			background-color: #2779bd;
		}

		.footer {
			background-color: #f9fafb;
			padding: 20px;
			text-align: center;
			font-size: 13px;
			color: #777;
			border-top: 1px solid #eee;
		}

		.footer p {
			margin: 6px 0;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="header">
			<img src="https://github.com/vybekid1/fcs/blob/main/assets/images/logo.png?raw=true" alt="Company Logo">
		</div>
		<div class="content">
			<h1>Create Your First Service</h1>
			<p>Hi {{ $freelancer->name }},</p>
			<p>We noticed that you haven’t created any services yet on our platform. To get started and attract clients, it’s important to create at least one service.</p>
			<p>Creating a service is simple and helps you showcase your skills to potential clients. Don’t miss out on opportunities to grow your freelance business!</p>
			<a href="{{ url('/my')}}" class="btn">🚀 Create Service Now</a>
		</div>
		<div class="footer">
			<p>If you have any questions or need assistance, feel free to contact our support team.</p>
			<p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
		</div>
	</div>
</body>

</html>