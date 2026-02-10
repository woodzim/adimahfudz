<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Reset Password</title>
	<style>
		.btn { display:inline-block; padding:12px 20px; background:#2563eb; color:#fff; border-radius:8px; text-decoration:none }
		body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; color:#111827 }
		.container { max-width:640px; margin:24px auto; padding:20px; background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.06) }
	</style>
</head>
<body>
	<div class="container">
		<h1 style="font-size:20px; margin-bottom:8px">Reset Password</h1>
		<p>Halo {{ $user->name }},</p>
		<p>Kami menerima permintaan untuk mereset password akun Anda. Klik tombol di bawah untuk membuka halaman reset password. Tautan ini hanya berlaku selama 15 menit.</p>

		<p style="margin:18px 0">
			<a href="{{ $resetUrl }}" class="btn">Reset Password</a>
		</p>

		<p>Jika Anda tidak meminta reset password, abaikan email ini.</p>

		<p>Terima kasih,<br>Tim ADI MAHFUDZ WUHADJI</p>
	</div>
</body>
</html>
