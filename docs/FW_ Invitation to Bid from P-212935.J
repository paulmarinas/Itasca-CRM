Delivered-To: jdileonardi@wallprotex.com
Received: by 2002:a5d:44ce:0:0:0:0:0 with SMTP id z14csp6491138wrr;
        Fri, 15 Mar 2019 05:51:52 -0700 (PDT)
X-Received: by 2002:a5e:d618:: with SMTP id w24mr1195028iom.164.1552654312347;
        Fri, 15 Mar 2019 05:51:52 -0700 (PDT)
ARC-Seal: i=1; a=rsa-sha256; t=1552654312; cv=none;
        d=google.com; s=arc-20160816;
        b=aJYIqMe4jxe5fFyhA5ogVr77XsdJM0piIO1WHFzBq2AUuQqzN5VRskfDbDFFsDg9O2
         fP3yaw0PcG21tpEL35ybEOOmUWgHKn80Grz1dccgZxDkoTekvVAr8+xMAVrftHWLcYr5
         3C9m2OMgLnDMCEOGZGiXM6uuz9bac+gXHb7ZNhyQiP3fFPGqrTqz8ulPgp9hKFfXVhe3
         teaGyTVPEDvmKOu5XemP5W+/7ZquUEIah5B/unq6oeHBqw2Ll4ciZNPdJLxzcrv0WYXn
         AzWqrFlO7/W58Q93EGAhiCBfkcjeMiIfQHEBGghBz9UKpJRsfqXedRYay1gRPf0PnY4W
         fFDg==
ARC-Message-Signature: i=1; a=rsa-sha256; c=relaxed/relaxed; d=google.com; s=arc-20160816;
        h=content-language:thread-index:mime-version:message-id:date:subject
         :in-reply-to:references:to:from:dkim-signature;
        bh=8rpDsikRv6dYQT/QUDRKvYTgpNNw792AdF/3Qe1nIW0=;
        b=Zpc3S80l6OlXZhe4FDYSch0UCkz2prWy8aLSlW1skZxNDFu7pOt/dUULVCJbhbIWk7
         u46yZiJqoGIp5Zx5+9g5JSkUKBjGKIfePx6EiCo66booJr0VD3+438nNCjgksN8qN5wC
         AK02bjSIPvWlsrmRXk8GOB7xFbACC6sX/7n8OrVAvfYJ/RYMw3HRzS7x7TLCaDs2t9ue
         qPGLztxW6dNQx6wx3gccYI14PPffhLSawe5sJ3ItFALSfsPMhoMO2j/6xItG+V7NNwvt
         UB1+36prOCLEO6tOT/V6vbbQ8aBpM7Wc3yyOizH73m4sDN9gWCTbz7THWTA7P5QXCwrI
         QTdg==
ARC-Authentication-Results: i=1; mx.google.com;
       dkim=pass header.i=@wallprotex-com.20150623.gappssmtp.com header.s=20150623 header.b=WfSvipDZ;
       spf=pass (google.com: domain of jpeyer@wallprotex.com designates 209.85.220.41 as permitted sender) smtp.mailfrom=jpeyer@wallprotex.com
Return-Path: <jpeyer@wallprotex.com>
Received: from mail-sor-f41.google.com (mail-sor-f41.google.com. [209.85.220.41])
        by mx.google.com with SMTPS id e21sor1009272iob.145.2019.03.15.05.51.52
        for <jdileonardi@wallprotex.com>
        (Google Transport Security);
        Fri, 15 Mar 2019 05:51:52 -0700 (PDT)
Received-SPF: pass (google.com: domain of jpeyer@wallprotex.com designates 209.85.220.41 as permitted sender) client-ip=209.85.220.41;
Authentication-Results: mx.google.com;
       dkim=pass header.i=@wallprotex-com.20150623.gappssmtp.com header.s=20150623 header.b=WfSvipDZ;
       spf=pass (google.com: domain of jpeyer@wallprotex.com designates 209.85.220.41 as permitted sender) smtp.mailfrom=jpeyer@wallprotex.com
DKIM-Signature: v=1; a=rsa-sha256; c=relaxed/relaxed;
        d=wallprotex-com.20150623.gappssmtp.com; s=20150623;
        h=from:to:references:in-reply-to:subject:date:message-id:mime-version
         :thread-index:content-language;
        bh=8rpDsikRv6dYQT/QUDRKvYTgpNNw792AdF/3Qe1nIW0=;
        b=WfSvipDZISJ+XGNmt5fbZJEs7Tm4v3Nm+N4kYU8VdTofVzNBLdRGAV5fS/DLt69/mt
         XryPyPBGWo12qgY6eB2/a+mRiuRDTFEKODxEisewt4LOePbI1ncUYHMwsPLSIzTMs2lE
         VmHYc0oaTJ7rg7pC1BQocMwVinDPaCc8YSYsWM1jDwCkH1i8PXS3z12bOa+jAoHMT9V2
         D8alS0ZF7V7N0ZhbZ6nGnR4ZXfIbGAKzromyMtYdc3yVDMufX+DZTucnFNFjcG/ny+ro
         K5Mki32dgksEz6g1b2cbuxYlvBcoQtFECtOsFr/SZ20zTudB50oiagxnDS/6y6unJSNh
         3Zpw==
X-Google-DKIM-Signature: v=1; a=rsa-sha256; c=relaxed/relaxed;
        d=1e100.net; s=20161025;
        h=x-gm-message-state:from:to:references:in-reply-to:subject:date
         :message-id:mime-version:thread-index:content-language;
        bh=8rpDsikRv6dYQT/QUDRKvYTgpNNw792AdF/3Qe1nIW0=;
        b=T0ok/UJAOlsBh2uyhctLd1Z5UImdOt4THat5kWknk5bAnRFTYTWeUdcIz0jinOQQxQ
         u3lINipFUakfEmQVxL43kDJeZxyVuyuWHXjwHXteqw4hG5IXTZtZIQ2oMAzHfJg3dCCw
         e/9iBLlhah2PKutTslha4eshlTH0FBHN3jaX6PEgoP3NOX3VdsZ1eD1cFXsxQRAaUCEv
         BrvXhLtpg3mivUaD5wPfJKP7vo+dJ/lI667FvDhUQ6354HFzZLBbPByWYrmmqoJIf2nW
         zZgG5qe658ROLPqCLv9bJEJAZln447fgvN72GFO/kMlEhYM+E67vRDM1vN6nWnjaWT2L
         iedw==
X-Gm-Message-State: APjAAAVBe0EWC4/Mb1R0d1LIXJ601/xKkXKeGZOgp9Dhi4m/cPXyPTpA
	ak2v9DHOYtHbeW9IZLDN/w5+DGkPuNQ1Yw==
X-Google-Smtp-Source: APXvYqzQSDz0l8KlBlfI5MPjvAnCoC+q8UDGyXhg9rYhyKHw6YAszE4lxeuluXDOsRbbpQMV8uNjxA==
X-Received: by 2002:a5d:8d84:: with SMTP id b4mr2005366ioj.109.1552654311480;
        Fri, 15 Mar 2019 05:51:51 -0700 (PDT)
Return-Path: <jpeyer@wallprotex.com>
Received: from mattamd ([12.28.35.42])
        by smtp.gmail.com with ESMTPSA id a77sm923957itc.5.2019.03.15.05.51.49
        for <jdileonardi@wallprotex.com>
        (version=TLS1_2 cipher=ECDHE-RSA-AES128-SHA bits=128/128);
        Fri, 15 Mar 2019 05:51:50 -0700 (PDT)
From: "James Peyer" <jpeyer@wallprotex.com>
To: "'James Dileonardi'" <jdileonardi@wallprotex.com>
References: <9GTsKkE6Q92yUv2THNpnRQ@ismtpd0009p1sjc2.sendgrid.net> <CAHtHe0nSdT=39R66bstHCj6gw7=7XqPqTwv3A8mB9EUQ6o9Lxg@mail.gmail.com>
In-Reply-To: <CAHtHe0nSdT=39R66bstHCj6gw7=7XqPqTwv3A8mB9EUQ6o9Lxg@mail.gmail.com>
Subject: FW: Invitation to Bid from P.J. Hoerr, Inc. for University of Iowa - Convert 4th Floor to Inpatient Unit
Date: Fri, 15 Mar 2019 07:51:49 -0500
Message-ID: <003601d4db2d$dbc46700$934d3500$@wallprotex.com>
MIME-Version: 1.0
Content-Type: multipart/alternative;
	boundary="----=_NextPart_000_0037_01D4DB03.F2F4C7A0"
X-Mailer: Microsoft Outlook 15.0
Thread-Index: AQIH1DasHaPcLNbAvydZL+3AZ1QbagGo8tNbpZlrqhA=
Content-Language: en-us

This is a multipart message in MIME format.

------=_NextPart_000_0037_01D4DB03.F2F4C7A0
Content-Type: text/plain;
	charset="UTF-8"
Content-Transfer-Encoding: quoted-printable

=20

=20

From: Rick Oleson [mailto:roleson@wallprotex.com]=20
Sent: Tuesday, March 12, 2019 3:28 PM
To: James Peyer <jpeyer@wallprotex.com>
Subject: Fwd: Invitation to Bid from P.J. Hoerr, Inc. for University of =
Iowa - Convert 4th Floor to Inpatient Unit

=20

Korogard basis of design.

  1. Crash Rails. 2. Corner guards. 3. Impact-Resistant Wallcoverings=20

=20

Rick Oleson

VP Sales - Wallprotex ||Innovation around every corner

o: 630.333.9541  c: 630.815.2265

www.wallprotex.com <http://www.wallprotex.com> =20

=20

=20

=20

---------- Forwarded message ---------
From: Gabe Rodriguez <gabe@pjhoerr.com <mailto:gabe@pjhoerr.com> >
Date: Tue, Mar 12, 2019 at 2:15 PM
Subject: Invitation to Bid from P.J. Hoerr, Inc. for University of Iowa =
- Convert 4th Floor to Inpatient Unit
To: <ksmith@wallprotex.com <mailto:ksmith@wallprotex.com> >

=20


 =20


  <http://www.panteratools.com/images/88914.jpg>=20

INVITATION TO BID

=20


=20


 Your company has been invited to bid on the following project.


=20

=20


PROJECT
LOCATION

University of Iowa - Convert 4th Floor to Inpatient Unit
200 Hawkins Drive , Iowa City, IA


=20

=20

=20


BID DUE DATE

03/21/2019/02:00 PM Central

=20


=20

=20

=20


PRE-BID

,         =20

=20


=20

=20


=20

=20

=20


PROJECT DESCRIPTION


=20


This is an 8,300sf remodel of the South Wing of the 4th Floor from hotel =
rooms to patient rooms. The work includes interior demolition, new =
casework/millwork, D/F/H, glazing, plaster, framing, ceilings, resilient =
flooring, painting, visual display/signage/cubicle curtains/wall =
protection/toilet accessories/lockers, roller shades, pneumatic tube, =
fire suppression, plumbing, HVAC, electric.


=20

=20


QUESTIONS DUE

 Gabe@pjhoerr.com <mailto:Gabe@pjhoerr.com>=20

=20


START/END DATE

04/01/2019/

=20


ARCHITECT

CBRE Heery, Inc.=20

=20


PROJECT ESTIMATOR

Gabe@pjhoerr.com <mailto:Gabe@pjhoerr.com>   309-688-9567


=20

=20


=20

=20

=20


BID SUBMISSION / PROJECT ESTIMATOR


=20


Please email all bids to gabe@pjhoerr.com <mailto:gabe@pjhoerr.com>=20

=20


BID DOCUMENTS:


=20


To access plans  <http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD> =
CLICK HERE or go to www.pjhoerrestimating.com =
<http://www.pjhoerrestimating.com>  and
enter Access Key:
B98F7FD8CD

=20


=20


 PLEASE INFORM US OF YOUR INTENT TO BID BELOW OR ON
THE PROJECT WALL



 <http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD/ACCEPT> ACCEPT

 <http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD/DECLINE> DECLINE

 <http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD> VIEW DRAWINGS


=20

=20


PLEASE FORWARD ALL BID QUESTIONS TO Gabe@pjhoerr.com =
<mailto:Gabe@pjhoerr.com> .


=20

=20


 Gabe Rodriguez
PJ Hoerr Inc.
O: 309-688-9567
F: 309-688-9556


=20


Note: This message was sent from an Automated Project Messaging System. =
If you do not wish to receive these emails, please contact the Sender or =
visit http://www.pjhoerrestimating.com/optout to remove yourself from =
our system.


=20

  =
<http://sendgrid.panteramail.com/wf/open?upn=3DvCysaDucw8xQl6ySFxAbtIaFSq=
GSh4HnpG8DMFsJF5niq1GmohYpsPSRFOt392UQtbx2x4jHZkdVDqPc4wgv44sroipL5F7pimF=
dWJqyiXMdD61F0tkAw9C23QrqD1Eu5YqYMx9Jb4LGn5y8eksr-2FXlTLUwZh5FwczhB9HJqkW=
YZsHvbDW3T-2FkPPH6664CCk8wMQncaslcTIXZJoxcBJeylCwTCgAbQyifz2-2Fo-2FVIXu-2=
F9CmNzAXI9B2ns4vxn4t2Wb72IWjK23-2F-2FcXTjhoKrOQ-3D-3D>=20


------=_NextPart_000_0037_01D4DB03.F2F4C7A0
Content-Type: text/html;
	charset="UTF-8"
Content-Transfer-Encoding: quoted-printable

<html xmlns:v=3D"urn:schemas-microsoft-com:vml" =
xmlns:o=3D"urn:schemas-microsoft-com:office:office" =
xmlns:w=3D"urn:schemas-microsoft-com:office:word" =
xmlns:m=3D"http://schemas.microsoft.com/office/2004/12/omml" =
xmlns=3D"http://www.w3.org/TR/REC-html40"><head><meta =
http-equiv=3DContent-Type content=3D"text/html; charset=3Dutf-8"><meta =
name=3DGenerator content=3D"Microsoft Word 15 (filtered medium)"><!--[if =
!mso]><style>v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
w\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style><![endif]--><style><!--
/* Font Definitions */
@font-face
	{font-family:Helvetica;
	panose-1:2 11 6 4 2 2 2 2 2 4;}
@font-face
	{font-family:"Cambria Math";
	panose-1:2 4 5 3 5 4 6 3 2 4;}
@font-face
	{font-family:Calibri;
	panose-1:2 15 5 2 2 2 4 3 2 4;}
@font-face
	{font-family:Georgia;
	panose-1:2 4 5 2 5 4 5 2 3 3;}
/* Style Definitions */
p.MsoNormal, li.MsoNormal, div.MsoNormal
	{margin:0in;
	margin-bottom:.0001pt;
	font-size:12.0pt;
	font-family:"Times New Roman",serif;}
a:link, span.MsoHyperlink
	{mso-style-priority:99;
	color:blue;
	text-decoration:underline;}
a:visited, span.MsoHyperlinkFollowed
	{mso-style-priority:99;
	color:purple;
	text-decoration:underline;}
p
	{mso-style-priority:99;
	mso-margin-top-alt:auto;
	margin-right:0in;
	mso-margin-bottom-alt:auto;
	margin-left:0in;
	font-size:12.0pt;
	font-family:"Times New Roman",serif;}
span.EmailStyle19
	{mso-style-type:personal-reply;
	font-family:"Calibri",sans-serif;
	color:#1F497D;}
.MsoChpDefault
	{mso-style-type:export-only;
	font-family:"Calibri",sans-serif;}
@page WordSection1
	{size:8.5in 11.0in;
	margin:1.0in 1.0in 1.0in 1.0in;}
div.WordSection1
	{page:WordSection1;}
--></style><!--[if gte mso 9]><xml>
<o:shapedefaults v:ext=3D"edit" spidmax=3D"1026" />
</xml><![endif]--><!--[if gte mso 9]><xml>
<o:shapelayout v:ext=3D"edit">
<o:idmap v:ext=3D"edit" data=3D"1" />
</o:shapelayout></xml><![endif]--></head><body lang=3DEN-US link=3Dblue =
vlink=3Dpurple><div class=3DWordSection1><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt;font-family:"Calibri",sans-serif;color:#1F497D'=
><o:p>&nbsp;</o:p></span></p><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt;font-family:"Calibri",sans-serif;color:#1F497D'=
><o:p>&nbsp;</o:p></span></p><p class=3DMsoNormal><b><span =
style=3D'font-size:11.0pt;font-family:"Calibri",sans-serif'>From:</span><=
/b><span style=3D'font-size:11.0pt;font-family:"Calibri",sans-serif'> =
Rick Oleson [mailto:roleson@wallprotex.com] <br><b>Sent:</b> Tuesday, =
March 12, 2019 3:28 PM<br><b>To:</b> James Peyer =
&lt;jpeyer@wallprotex.com&gt;<br><b>Subject:</b> Fwd: Invitation to Bid =
from P.J. Hoerr, Inc. for University of Iowa - Convert 4th Floor to =
Inpatient Unit<o:p></o:p></span></p><p =
class=3DMsoNormal><o:p>&nbsp;</o:p></p><div><div><p =
class=3DMsoNormal><span =
style=3D'font-family:"Arial",sans-serif'>Korogard basis of =
design.<o:p></o:p></span></p></div><div><p class=3DMsoNormal><span =
style=3D'font-family:"Arial",sans-serif'>&nbsp; 1. Crash Rails. 2. =
Corner guards. 3. Impact-Resistant =
Wallcoverings&nbsp;<o:p></o:p></span></p></div><div><p =
class=3DMsoNormal><span =
style=3D'font-family:"Arial",sans-serif'>&nbsp;<o:p></o:p></span></p></di=
v><div><div><div><div><div><div><div><div><p class=3DMsoNormal><b><span =
style=3D'font-family:"Georgia",serif'>Rick =
Oleson</span></b><o:p></o:p></p><div><p class=3DMsoNormal><span =
style=3D'font-family:"Georgia",serif'>VP Sales - Wallprotex =
||</span><span =
style=3D'font-family:"Helvetica",sans-serif;color:#FF9900'>Innovation =
around every corner</span><o:p></o:p></p></div><div><p =
class=3DMsoNormal><span style=3D'font-family:"Georgia",serif'>o: =
630.333.9541&nbsp; c: 630.815.2265</span><o:p></o:p></p></div><div><p =
class=3DMsoNormal><b><span =
style=3D'font-family:"Georgia",serif;color:#E69138;background:white'><a =
href=3D"http://www.wallprotex.com" =
target=3D"_blank">www.wallprotex.com</a>&nbsp;</span></b><o:p></o:p></p><=
/div><div><div><div =
style=3D'margin-top:6.0pt'><div><div><div><div><div><div><div><div><div><=
div><div><div><div><div><div><div><p =
style=3D'mso-margin-top-alt:0in;margin-right:0in;margin-bottom:0in;margin=
-left:1.5pt;margin-bottom:.0001pt;font-stretch:normal'><span =
style=3D'font-family:"Helvetica",sans-serif'><o:p>&nbsp;</o:p></span></p>=
<div><p class=3DMsoNormal><span =
style=3D'font-family:"Helvetica",sans-serif'><o:p>&nbsp;</o:p></span></p>=
</div></div></div></div></div></div></div></div></div></div></div></div><=
/div></div></div></div></div></div></div></div></div></div></div></div></=
div></div></div></div><p class=3DMsoNormal =
style=3D'margin-bottom:12.0pt'><o:p>&nbsp;</o:p></p><div><div><p =
class=3DMsoNormal>---------- Forwarded message ---------<br>From: =
<strong>Gabe Rodriguez</strong> &lt;<a =
href=3D"mailto:gabe@pjhoerr.com">gabe@pjhoerr.com</a>&gt;<br>Date: Tue, =
Mar 12, 2019 at 2:15 PM<br>Subject: Invitation to Bid from P.J. Hoerr, =
Inc. for University of Iowa - Convert 4th Floor to Inpatient Unit<br>To: =
&lt;<a =
href=3D"mailto:ksmith@wallprotex.com">ksmith@wallprotex.com</a>&gt;<o:p><=
/o:p></p></div><p class=3DMsoNormal =
style=3D'margin-bottom:12.0pt'><o:p>&nbsp;</o:p></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D1 cellspacing=3D1 =
cellpadding=3D0 width=3D"100%" style=3D'width:100.0%;border:solid silver =
6.0pt'><tr><td style=3D'border:none;padding:3.75pt 3.75pt 3.75pt =
3.75pt'><p class=3DMsoNormal>&nbsp; <o:p></o:p></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr><td =
width=3D"50%" style=3D'width:50.0%;padding:.75pt .75pt .75pt .75pt'><p =
class=3DMsoNormal align=3Dcenter style=3D'text-align:center'><img =
border=3D0 id=3D"_x0000_i1025" =
src=3D"http://www.panteratools.com/images/88914.jpg" alt=3D"Company =
Logo"><o:p></o:p></p></td><td width=3D"50%" =
style=3D'width:50.0%;padding:.75pt .75pt .75pt .75pt'><p =
class=3DMsoNormal align=3Dcenter =
style=3D'text-align:center'><strong><span =
style=3D'font-size:20.0pt'>INVITATION TO =
BID</span></strong><o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal align=3Dcenter =
style=3D'text-align:center'>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><span =
style=3D'font-size:14.0pt'>&nbsp;Your company has been invited to bid on =
the following project.</span><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span =
style=3D'font-size:14.0pt'>PROJECT</span></strong><b><span =
style=3D'font-size:14.0pt'><br><strong>LOCATION</strong></span></b><o:p><=
/o:p></p></td><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><strong><span =
style=3D'font-size:14.0pt'>University of Iowa - Convert 4th Floor to =
Inpatient Unit</span></strong><b><span =
style=3D'font-size:14.0pt'><br></span></b><span =
style=3D'font-size:14.0pt'>200 Hawkins Drive , Iowa City, =
IA</span><o:p></o:p></p></td></tr><tr style=3D'height:.75pt'><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td style=3D'padding:.75pt =
.75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D1 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%;border:solid black =
1.0pt'><tr style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;border:none;padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><strong><span =
style=3D'font-size:14.0pt'>BID DUE =
DATE</span></strong><o:p></o:p></p></td><td =
style=3D'border:none;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span =
style=3D'font-size:14.0pt'>03/21/2019/02:00 PM =
Central</span></strong><o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D1 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%;border:solid black =
1.0pt'><tr style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;border:none;padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><strong><span =
style=3D'font-size:14.0pt'>PRE-BID</span></strong><o:p></o:p></p></td><td=
 style=3D'border:none;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><span style=3D'font-size:14.0pt'>, &nbsp; &nbsp; =
&nbsp; &nbsp; &nbsp;</span><o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D639 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><u><span style=3D'font-size:11.0pt'>PROJECT =
DESCRIPTION</span></u></strong><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt'>This is an 8,300sf remodel of the South Wing =
of the 4th Floor from hotel rooms to patient rooms. The work includes =
interior demolition, new casework/millwork, D/F/H, glazing, plaster, =
framing, ceilings, resilient flooring, painting, visual =
display/signage/cubicle curtains/wall protection/toilet =
accessories/lockers, roller shades, pneumatic tube, fire suppression, =
plumbing, HVAC, electric.</span><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span style=3D'font-size:11.0pt'>QUESTIONS =
DUE</span></strong><o:p></o:p></p></td><td style=3D'padding:.75pt .75pt =
.75pt .75pt;height:.75pt'><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt'>&nbsp;<a href=3D"mailto:Gabe@pjhoerr.com" =
target=3D"_blank">Gabe@pjhoerr.com</a></span><o:p></o:p></p></td></tr></t=
able></div><p class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span style=3D'font-size:11.0pt'>START/END =
DATE</span></strong><o:p></o:p></p></td><td style=3D'padding:.75pt .75pt =
.75pt .75pt;height:.75pt'><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt'>04/01/2019/</span><o:p></o:p></p></td></tr></t=
able></div><p class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span =
style=3D'font-size:11.0pt'>ARCHITECT</span></strong><o:p></o:p></p></td><=
td style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><span style=3D'font-size:11.0pt'>CBRE Heery, Inc. =
</span><o:p></o:p></p></td></tr></table></div><p class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D201 =
style=3D'width:150.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span style=3D'font-size:11.0pt'>PROJECT =
ESTIMATOR</span></strong><o:p></o:p></p></td><td style=3D'padding:.75pt =
.75pt .75pt .75pt;height:.75pt'><p class=3DMsoNormal><span =
style=3D'font-size:11.0pt'><a href=3D"mailto:Gabe@pjhoerr.com" =
target=3D"_blank">Gabe@pjhoerr.com</a> =
&nbsp;309-688-9567</span><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<o:p></o:p></p></td><td =
style=3D'padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D1 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%;border:solid black =
1.0pt'><tr style=3D'height:.75pt'><td width=3D638 =
style=3D'width:150.0pt;border:none;padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal><strong><u><span =
style=3D'font-size:11.0pt'>BID SUBMISSION / PROJECT =
ESTIMATOR</span></u></strong><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'border:none;padding:.75pt .75pt =
.75pt .75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'border:none;padding:.75pt .75pt =
.75pt .75pt;height:.75pt'><p class=3DMsoNormal><strong><span =
style=3D'font-size:11.0pt'>Please email all bids to <a =
href=3D"mailto:gabe@pjhoerr.com" =
target=3D"_blank">gabe@pjhoerr.com</a></span></strong><o:p></o:p></p></td=
></tr></table></div><p class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr><td =
style=3D'padding:.75pt .75pt .75pt .75pt'><p class=3DMsoNormal =
align=3Dcenter style=3D'text-align:center'><strong><span =
style=3D'font-size:11.0pt'>BID =
DOCUMENTS:</span></strong><o:p></o:p></p></td></tr><tr><td =
style=3D'padding:.75pt .75pt .75pt .75pt'><p class=3DMsoNormal =
align=3Dcenter =
style=3D'text-align:center'>&nbsp;<o:p></o:p></p></td></tr><tr><td =
style=3D'padding:.75pt .75pt .75pt .75pt'><p class=3DMsoNormal =
align=3Dcenter style=3D'text-align:center'><strong><span =
style=3D'font-size:14.0pt'>To access plans <a =
href=3D"http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD" =
target=3D"_blank"><span style=3D'color:red'>CLICK HERE</span></a><span =
style=3D'color:blue'>&nbsp;</span>or go to <u><span =
style=3D'color:blue'><a href=3D"http://www.pjhoerrestimating.com" =
target=3D"_blank">www.pjhoerrestimating.com</a></span></u><span =
style=3D'color:blue'>&nbsp;</span>and</span></strong><b><span =
style=3D'font-size:14.0pt'><br><strong>enter Access =
Key:</strong><br><strong>B98F7FD8CD</strong></span></b><o:p></o:p></p></t=
d></tr></table></div><p class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal align=3Dcenter =
style=3D'text-align:center'>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal align=3Dcenter =
style=3D'text-align:center'><span =
style=3D'font-size:14.0pt'>&nbsp;<strong>PLEASE INFORM US OF YOUR INTENT =
TO BID BELOW OR ON</strong><b><br><strong>THE PROJECT =
WALL</strong></b></span><o:p></o:p></p></td></tr><tr><td =
style=3D'padding:.75pt .75pt .75pt .75pt;border-radius:3px'><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D10 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:48.75pt'><td width=3D"33%" nowrap =
style=3D'width:33.0%;border:solid #006600 =
2.25pt;background:#009900;padding:3.0pt 3.0pt 3.0pt =
3.0pt;height:48.75pt'><p class=3DMsoNormal align=3Dcenter =
style=3D'text-align:center'><a =
href=3D"http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD/ACCEPT" =
target=3D"_blank"><b><span =
style=3D'font-size:16.0pt;color:white'>ACCEPT</span></b></a><o:p></o:p></=
p></td><td width=3D"33%" nowrap style=3D'width:33.0%;border:solid =
#990000 2.25pt;background:red;padding:3.0pt 3.0pt 3.0pt =
3.0pt;height:48.75pt;border-radius:3px'><p class=3DMsoNormal =
align=3Dcenter style=3D'text-align:center'><a =
href=3D"http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD/DECLINE" =
target=3D"_blank"><b><span =
style=3D'font-size:16.0pt;color:white'>DECLINE</span></b></a><o:p></o:p><=
/p></td><td width=3D"33%" nowrap style=3D'width:33.0%;border:solid =
#404040 2.25pt;background:gray;padding:3.0pt 3.0pt 3.0pt =
3.0pt;height:48.75pt;border-radius:3px'><p class=3DMsoNormal =
align=3Dcenter style=3D'text-align:center'><a =
href=3D"http://www.pjhoerrestimating.com/rsvp/B98F7FD8CD" =
target=3D"_blank"><b><span style=3D'font-size:16.0pt;color:white'>VIEW =
DRAWINGS</span></b></a><o:p></o:p></p></td></tr></table></div></td></tr><=
tr style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td width=3D639 =
style=3D'width:225.0pt;padding:.75pt .75pt .75pt .75pt;height:.75pt'><p =
class=3DMsoNormal><strong><span style=3D'font-size:11.0pt'>PLEASE =
FORWARD ALL BID QUESTIONS TO <a href=3D"mailto:Gabe@pjhoerr.com" =
target=3D"_blank">Gabe@pjhoerr.com</a>.</span></strong><o:p></o:p></p></t=
d></tr><tr style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div><p =
class=3DMsoNormal><span =
style=3D'display:none'><o:p>&nbsp;</o:p></span></p><div =
align=3Dcenter><table class=3DMsoNormalTable border=3D0 cellspacing=3D1 =
cellpadding=3D0 width=3D"95%" style=3D'width:95.0%'><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>&nbsp;<strong><span =
style=3D'font-size:11.0pt'>Gabe Rodriguez</span></strong><b><span =
style=3D'font-size:11.0pt'><br><strong><span style=3D'color:red'>PJ =
Hoerr Inc.</span></strong><br><strong>O: =
309-688-9567</strong><br><strong>F: =
309-688-9556</strong></span></b><o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p class=3DMsoNormal>Note: This message was sent =
from an Automated Project Messaging System. If you do not wish to =
receive these emails, please contact the Sender or visit <a =
href=3D"http://www.pjhoerrestimating.com/optout" =
target=3D"_blank">http://www.pjhoerrestimating.com/optout</a> to remove =
yourself from our system.<o:p></o:p></p></td></tr><tr =
style=3D'height:.75pt'><td style=3D'padding:.75pt .75pt .75pt =
.75pt;height:.75pt'><p =
class=3DMsoNormal>&nbsp;<o:p></o:p></p></td></tr></table></div></td></tr>=
</table></div><p class=3DMsoNormal><img border=3D0 width=3D1 height=3D1 =
id=3D"_x0000_i1026" =
src=3D"http://sendgrid.panteramail.com/wf/open?upn=3DvCysaDucw8xQl6ySFxAb=
tIaFSqGSh4HnpG8DMFsJF5niq1GmohYpsPSRFOt392UQtbx2x4jHZkdVDqPc4wgv44sroipL5=
F7pimFdWJqyiXMdD61F0tkAw9C23QrqD1Eu5YqYMx9Jb4LGn5y8eksr-2FXlTLUwZh5FwczhB=
9HJqkWYZsHvbDW3T-2FkPPH6664CCk8wMQncaslcTIXZJoxcBJeylCwTCgAbQyifz2-2Fo-2F=
VIXu-2F9CmNzAXI9B2ns4vxn4t2Wb72IWjK23-2F-2FcXTjhoKrOQ-3D-3D"><o:p></o:p><=
/p></div></div></div></body></html>
------=_NextPart_000_0037_01D4DB03.F2F4C7A0--

