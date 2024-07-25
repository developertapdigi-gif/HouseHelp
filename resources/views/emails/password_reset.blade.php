@extends('emails.master')
@section('content')
	<tr>
		<td style="text-align: center;">
			<h3 style="font-size:26px; font-weight: normal; color:#000; margin-bottom:0px; padding-bottom:0px;">Hi, {{$name}}</h3>
			<p style="font-size:22px; color:#241f20; letter-spacing:0.5px; margin-top:15px;margin-bottom:20px;">There was recently a request to change<br> 
				the password for your account. If you requested <br>
				this change, set a new password by <br>
			clicking below.</p>
			<a href="{{ route('supanel.reset.token', ['token' => $token ]) }}" target="_blank" style="    color: #fff; text-decoration: none;font-size: 20px;background: #000;padding: 8px 20px;">Reset Password
			</a>
			<br>
			<br>
			<br>
		</td>
	</tr>
	<tr style="background:#383838;">
		<td style="padding: 30px 0; color:#fff; text-align: center; font-size:16px; line-height: 24px; letter-spacing: 0.5px;">
			If you didn't ask to change your password, Don't worry! <br>
			Ignore this email and you password will remain the same.
		</td>
	</tr>
@endsection