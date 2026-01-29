<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Priest Invitation</title>
</head>

<body style="margin:0;padding:0;background-color:#1c1c1c;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#1c1c1c;padding:20px;">
<tr>
<td align="center">

<!-- Main Container -->
<table width="600" cellpadding="0" cellspacing="0" style="background-color:#2a2a2a;border-radius:10px;overflow:hidden;">

<!-- LOGO -->
<!-- <tr>
<td align="center" style="padding:20px;background-color:#111;">
<img src="http://127.0.0.1:8000/images/headerlogo.png
" width="120" alt="Temple Logo">

</td>
</tr> -->

<!-- HEADER -->
<tr>
<td style="background-color:#ff9800;background-image:linear-gradient(90deg,#ff9800,#ff5722);padding:20px;text-align:center;">

<h1 style="margin:0;color:#fff;font-size:24px;">
🕉️ Priest Invitation for Puja
</h1>

</td>
</tr>

<!-- CONTENT -->
<tr>
<td style="padding:25px;color:#eeeeee;font-size:15px;line-height:1.7;">

<p>
You have received a new puja inquiry.<br>

</p>

<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;margin-top:15px;">
<tr style="background-color:#333;">
<td><strong>Name </strong></td>
<td>{{ $data->priest_name }}</td>
</tr>
<tr>
<td><strong>Email </strong></td>
<td>{{ $data->priest_email }}</td>
</tr>
<tr style="background-color:#333;">
<td><strong>Puja Name </strong></td>
<td>{{ $data->puja_name }}</td>
</tr>
<tr>
<td><strong>Date </strong></td>
<td>{{ $data->puja_date }}</td>
</tr>
<tr style="background-color:#333;">
<td><strong>Time </strong></td>
<td>{{ $data->puja_time }}</td>
</tr>
<tr>
<td><strong>Address </strong></td>
<td>{{ $data->address }}</td>
</tr>
</table>

<!-- BUTTON -->
<div style="text-align:center;margin-top:30px;">
<a href="{{ url('/inquiry/'.$data->id) }}"
style="
background:#ff9800;
color:#000;
padding:14px 30px;
text-decoration:none;
font-weight:bold;
border-radius:30px;
display:inline-block;">
View Inquiry / विवरण देखें
</a>
</div>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style="background-color:#111;padding:15px;text-align:center;color:#888;font-size:12px;">
© {{ date('Y') }} Temple Services  
<br>
This is an automated email | यह एक स्वचालित ईमेल है
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
