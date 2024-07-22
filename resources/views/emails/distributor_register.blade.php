@extends('emails.master')
@section('content')
<tr>
   <td style="padding:35px 37px 35px 32px; text-align:left;">
      <p style="font-size: 21px; text-align: left; line-height:32px; margin:0; padding:0 0 25px; color:#000">
       Hi, {{$name}} </p>
      <p style="font-size: 21px; text-align: left; line-height:32px; margin:0; padding:0;  color:#000">     
         Your Account has been created as Distributor.</p>
      <p style="font-size:22px; color:#241f20; letter-spacing:0.5px; margin-top:15px">
					Please set your password on bellow link: 
		</p>
		 <a href="{{ route('reset.token', ['token' => $token ]) }}" target="_blank" style="    color: #fff; text-decoration: none;font-size: 20px;background: #000;padding: 8px 20px;">Reset Password
         </a>
   </td>
</tr>
@endsection