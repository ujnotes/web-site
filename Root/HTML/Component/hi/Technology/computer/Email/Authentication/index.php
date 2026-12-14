<div id='message'>
		<?php $alt='एक आवर्धक काँच के नीचे लिफ़ाफ़े की मोम की मुहर।'; require('../HTML/Fragment/Component_cover.php') ?>
	<h2 class='center'><?php echo $desc; ?></h2>
	<h3>ईमेल प्रमाणीकरण क्या है?</h3>
	<p>
		ईमेल प्रमाणीकरण से संदेश पाने वाला सर्वर जाँच सकता है कि संदेश को उसके दिखाई देने वाले From पते का डोमेन इस्तेमाल करने की अनुमति है या नहीं। मान लीजिए कोई रसीद <code class='inline'>orders@example.com</code> से आई दिखती है। पाने वाला सर्वर देख सकता है कि क्या <code class='inline'>example.com</code> ने भेजने वाले सर्वर को अनुमति दी है या किसी डिजिटल हस्ताक्षर के ज़रिए संदेश की ज़िम्मेदारी ली है।
	</p>
	<p>
		एक ईमेल में प्रेषक के एक से अधिक पते होते हैं। <strong>दिखाई देने वाला From</strong> वह पता है जो इनबॉक्स में दिखता है। <strong>लिफ़ाफ़े का प्रेषक पता</strong> SMTP के दौरान पाने वाले सर्वर को बताया जाता है। संदेश न पहुँच सके तो आम तौर पर इसी पते पर उसकी सूचना जाती है। अंतिम मेल सर्वर इसे प्रायः <code class='inline'>Return-Path</code> हेडर में दर्ज करता है। किसी रसीद में From पता <code class='inline'>orders@example.com</code> हो सकता है, जबकि संदेश न पहुँचने की सूचना <code class='inline'>bounce@mailer.example</code> पर जाती है।
	</p>
	<p>
		डाक का एक पत्र सोचिए। पत्र के ऊपर लिखे नाम से पता चलता है कि उसे किसने लिखा। लिफ़ाफ़े पर लिखा वापसी का पता बताता है कि पत्र न पहुँच सके तो डाकघर उसे कहाँ लौटाए। ईमेल में कोई सेवा किसी और की ओर से ये सूचनाएँ सँभाल सकती है।
	</p>
	<h3>SPF, DKIM और DMARC क्या जाँचते हैं?</h3>
	<ul class="list-bullet content-list">
		<li><div><strong>SPF (Sender Policy Framework)</strong> जाँचता है कि जुड़ने वाले सर्वर के IP पते को लिफ़ाफ़े के प्रेषक डोमेन ने अनुमति दी है या नहीं। डोमेन ये नियम DNS के TXT रिकॉर्ड में देता है। SPF सर्वर के SMTP अभिवादन में बताए गए नाम को भी जाँच सकता है, जैसे जब लिफ़ाफ़े का प्रेषक पता खाली हो।</div></li>
		<li><div><strong>DKIM (DomainKeys Identified Mail)</strong> भेजने वाली सेवा को संदेश पर डिजिटल हस्ताक्षर करने देता है। <code class='inline'>DKIM-Signature</code> हेडर में हस्ताक्षर करने वाला डोमेन (<code class='inline'>d=</code>) और उसकी कुंजी पहचानने वाला सेलेक्टर (<code class='inline'>s=</code>) होता है। पाने वाला सर्वर इन दोनों से DNS में सार्वजनिक कुंजी ढूँढता है और जाँचता है कि हस्ताक्षर वाले हेडर और संदेश का मुख्य भाग सही हैं।</div></li>
		<li><div><strong>DMARC (Domain-based Message Authentication, Reporting and Conformance)</strong> सफल जाँच में प्रमाणित डोमेन की तुलना दिखाई देने वाले From पते के डोमेन से करता है। डोमेन का मालिक रिपोर्ट मँगा सकता है और बता सकता है कि जाँच में विफल संदेशों के साथ कैसा व्यवहार किया जाए।</div></li>
	</ul>
	<p>
		DMARC की जाँच तब सफल होती है जब <strong>SPF सफल हो और उसका प्रमाणित डोमेन From से मेल खाए</strong>, या <strong>DKIM सफल हो और हस्ताक्षर का डोमेन From से मेल खाए</strong>। दोनों में से एक का सफल होना काफ़ी है। सामान्य नियम में एक ही संगठनात्मक डोमेन के पते मेल खा सकते हैं। मसलन, <code class='inline'>bounce.example.com</code> और <code class='inline'>example.com</code> मेल खा सकते हैं। सख़्त नियम में दोनों डोमेन बिल्कुल एक जैसे होने चाहिए। SPF के लिए यह नियम <code class='inline'>aspf</code> और DKIM के लिए <code class='inline'>adkim</code> तय करता है।
	</p>
	<p>
		<strong>MX रिकॉर्ड</strong> बताता है कि डोमेन के लिए आने वाला मेल किन सर्वरों पर जाए। पाने वाले सर्वरों में सबसे कम वरीयता संख्या वाले सर्वर को पहले आज़माया जाता है। भेजने की SPF या DKIM व्यवस्था बदलने पर जवाब पाने के लिए इस्तेमाल होने वाले सर्वर बदलने की ज़रूरत नहीं पड़ती।
	</p>
	<svg xmlns="http://www.w3.org/2000/svg" id="email-auth-flow-hi" lang="hi" role="img" aria-labelledby="email-auth-flow-hi-title email-auth-flow-hi-desc" viewBox="0 0 560 473"><title id="email-auth-flow-hi-title">पाने वाला सर्वर DMARC की जाँच कैसे करता है</title><desc id="email-auth-flow-hi-desc">पाने वाला मेल सर्वर लिफ़ाफ़े के प्रेषक डोमेन पर SPF और हस्ताक्षर पर DKIM की जाँच करता है। कोई एक जाँच सफल हो और उसका डोमेन दिखाई देने वाले From डोमेन से मेल खाए, तो DMARC सफल है। वरना सर्वर प्रकाशित DMARC नीति पर विचार करता है।</desc><style>#email-auth-flow-hi{--ink:#40516f;--sub:#4b5a72;--start:#eaf0f9;--check:#f5f8fd;--decision:#eef2fb;--pass:#e0f3e9;--fail:#faeee1;display:block;width:100%;max-width:620px;height:auto;margin:1.25rem auto}#email-auth-flow-hi text{fill:var(--ink);font:700 22px system-ui,"Nirmala UI","Noto Sans Devanagari",sans-serif;text-anchor:middle}#email-auth-flow-hi .detail{fill:var(--sub);font-size:17px;font-weight:450}#email-auth-flow-hi .branch{font-size:18px}#email-auth-flow-hi rect{stroke:var(--ink);stroke-width:1.6}#email-auth-flow-hi .link{fill:none;stroke:var(--ink);stroke-width:1.8;stroke-linejoin:round;stroke-linecap:round}#email-auth-flow-hi .arrow{fill:var(--ink)}html.dark-mode #email-auth-flow-hi{--ink:#d8e4f0;--sub:#bed0e3;--start:#25354b;--check:#1d2a3d;--decision:#273752;--pass:#1d3e35;--fail:#463427}@media(prefers-color-scheme:dark){svg:root#email-auth-flow-hi{--ink:#d8e4f0;--sub:#bed0e3;--start:#25354b;--check:#1d2a3d;--decision:#273752;--pass:#1d3e35;--fail:#463427}}</style><defs><marker id="email-auth-flow-hi-arrow" viewBox="0 0 10 10" markerWidth="5" markerHeight="5" refX="9" refY="5" orient="auto"><path class="arrow" d="M0 0l10 5-10 5z"/></marker></defs><path class="link" d="M280 62v22H141v21" marker-end="url(#email-auth-flow-hi-arrow)"/><path class="link" d="M280 62v22h139v21" marker-end="url(#email-auth-flow-hi-arrow)"/><path class="link" d="M141 206v22h139v22" marker-end="url(#email-auth-flow-hi-arrow)"/><path class="link" d="M419 206v22H280"/><path class="link" d="M280 324v23H141v45" marker-end="url(#email-auth-flow-hi-arrow)"/><path class="link" d="M280 324v23h139v45" marker-end="url(#email-auth-flow-hi-arrow)"/><rect x="109" y="10" width="342" height="52" rx="26" fill="var(--start)"/><text x="280" y="43">पाने वाला मेल सर्वर</text><rect x="10" y="105" width="262" height="101" rx="13" fill="var(--check)"/><text x="141" y="134">SPF</text><text x="141" y="163" class="detail">क्या भेजने वाला IP अधिकृत है?</text><text x="141" y="188" class="detail">लिफ़ाफ़े का प्रेषक डोमेन</text><rect x="288" y="105" width="262" height="101" rx="13" fill="var(--check)"/><text x="419" y="134">DKIM</text><text x="419" y="163" class="detail">क्या हस्ताक्षर वैध है?</text><text x="419" y="188" class="detail">हस्ताक्षर का डोमेन (d=)</text><rect x="51" y="250" width="458" height="74" rx="13" fill="var(--decision)"/><text x="280" y="279">क्या कोई जाँच सफल हुई और उसका डोमेन</text><text x="280" y="308">दिखने वाले From से मेल खाता है?</text><text x="119" y="377" class="branch">हाँ</text><text x="396" y="377" class="branch">नहीं</text><rect x="10" y="392" width="262" height="69" rx="13" fill="var(--pass)"/><text x="141" y="420">DMARC सफल</text><text x="141" y="446" class="detail">एक मेल खाती सफल जाँच काफ़ी है</text><rect x="288" y="392" width="262" height="69" rx="13" fill="var(--fail)"/><text x="419" y="420">DMARC विफल</text><text x="419" y="446" class="detail">सर्वर नीति पर विचार करता है</text></svg>
	<h3>किसी दुकान की ओर से कोई और रसीद भेजे तो SPF कैसे सफल होता है?</h3>
	<p>
		मान लीजिए किसी दुकान का From पता <code class='inline'>orders@example.com</code> है। उसका ईकॉमर्स प्लेटफ़ॉर्म लिफ़ाफ़े के प्रेषक के तौर पर <code class='inline'>bounce@mailer.example</code> इस्तेमाल करता है और <code class='inline'>d=example.com</code> से हस्ताक्षर करता है। पाने वाला सर्वर ऐसा परिणाम दर्ज कर सकता है।
	</p>
	<pre class='indent-c'><code class='block'>From: Example Store &lt;orders@example.com&gt;
Return-Path: &lt;bounce@mailer.example&gt;
Authentication-Results: mx.example.net;
    spf=pass smtp.mailfrom=bounce@mailer.example;
    dkim=pass header.d=example.com header.s=orders;
    dmarc=pass header.from=example.com</code></pre>
	<p>
		SPF की जाँच <code class='inline'>mailer.example</code> के लिए सफल हुई। DKIM की जाँच <code class='inline'>example.com</code> के लिए सफल हुई, जो दिखाई देने वाले From डोमेन से मेल खाता है। इसलिए इस संदेश की DMARC जाँच DKIM से सफल हुई। इस व्यवस्था में सर्वर <code class='inline'>mailer.example</code> पर SPF रिकॉर्ड देखता है। अगर प्लेटफ़ॉर्म वापसी की सूचनाओं के लिए <code class='inline'>example.com</code> के नीचे आपका अपना डोमेन इस्तेमाल करता है, तो उसी नाम के लिए प्लेटफ़ॉर्म के DNS निर्देश मानें।
	</p>
	<p>
		ब्राउज़र में Gmail का संदेश खोलें और <strong>More</strong> मेनू में <strong>Show original</strong> चुनें। अपने मेल प्रदाता का जोड़ा हुआ <code class='inline'>Authentication-Results</code> हेडर देखें। <code class='inline'>smtp.mailfrom</code> और सफल DKIM हस्ताक्षर का डोमेन <code class='inline'>header.from</code> से मिलाएँ। अगर परिणाम में <code class='inline'>header.i</code> है और <code class='inline'>header.d</code> नहीं है, तो उससे जुड़ा <code class='inline'>DKIM-Signature</code> ढूँढ कर उसका <code class='inline'>d=</code> देखें। एक संदेश में कई हस्ताक्षर हो सकते हैं।
	</p>
	<h3>संदेश फ़ॉरवर्ड करने पर क्या बदलता है?</h3>
	<p>
		अंतिम इनबॉक्स को संदेश फ़ॉरवर्ड करने वाले सर्वर से मिलता है। इस चरण में मूल प्रेषक की SPF जाँच विफल हो सकती है। Sender Rewriting Scheme (SRS) इस्तेमाल करने वाला फ़ॉरवर्डर लिफ़ाफ़े के प्रेषक पते में अपना डोमेन डाल देता है। SPF उस डोमेन के लिए सफल हो सकता है। वह डोमेन आम तौर पर मूल प्रेषक के संगठनात्मक डोमेन से अलग होता है।
	</p>
	<p>
		अगर हस्ताक्षर किए गए हिस्से बदलें नहीं, तो From से मेल खाने वाला DKIM हस्ताक्षर फ़ॉरवर्डिंग के बाद भी DMARC को सफल कर सकता है। कोई मेलिंग सूची संदेश के नीचे अपना फ़ुटर जोड़ दे या हस्ताक्षर में शामिल विषय बदल दे, तो हस्ताक्षर की जाँच विफल हो सकती है। फ़ॉरवर्डिंग सेवा Authenticated Received Chain (ARC) के ज़रिए दर्ज कर सकती है कि उसे संदेश मिलने पर कौन-सी जाँच सफल थी। अंतिम प्रदाता किसी भरोसेमंद मध्यस्थ की वैध ARC शृंखला को ध्यान में रखकर संदेश पर फ़ैसला कर सकता है।
	</p>
	<h3>कौन-से DNS रिकॉर्ड जाँचें?</h3>
	<ul class="list-bullet content-list">
		<li><div><strong>SPF</strong> लिफ़ाफ़े के प्रेषक डोमेन पर रखें। हर DNS नाम पर एक SPF रिकॉर्ड दें। DNS में जानकारी खोजने वाले SPF नियमों की सीमा दस है। किसी <code class='inline'>include</code> के भीतर वाले नियम भी गिने जाते हैं। एक नाम पर कई SPF रिकॉर्ड होने या सीमा पार होने पर <code class='inline'>permerror</code> आ सकता है। अनुमति वाले प्रेषकों के नियम अंतिम <code class='inline'>all</code> से पहले रखें।</div></li>
		<li><div><strong>DKIM</strong> की सार्वजनिक कुंजी TXT रिकॉर्ड में या प्रदाता के दिए CNAME के ज़रिए मिलती है। उदाहरण है <code class='inline'>orders._domainkey.example.com</code>। हर सेवा और नई कुंजी के लिए अलग सेलेक्टर रखें। प्रदाता की सुविधा हो तो 2048-बिट RSA कुंजी चुनें। DNS लगाने के बाद जाँचें कि सेवा संदेश पर हस्ताक्षर कर रही है।</div></li>
		<li><div><strong>DMARC</strong> का TXT रिकॉर्ड <code class='inline'>_dmarc.example.com</code> जैसे नाम पर होता है। सबडोमेन अपनी नीति दे सकता है। अगर वह संगठनात्मक डोमेन की नीति लेता है, तो उस रिकॉर्ड का <code class='inline'>sp=</code> टैग मौजूद सबडोमेनों के लिए अलग नीति तय कर सकता है। <code class='inline'>sp=</code> न हो तो <code class='inline'>p=</code> लागू होता है।</div></li>
		<li><div><strong>मेल सर्वर का DNS</strong> तब जाँचें जब भेजने वाला सर्वर आप चलाते हों। देखें कि भेजने वाले IP का रिवर्स DNS (PTR) ऐसे होस्टनाम की ओर इशारा करता है जिसके A या AAAA रिकॉर्ड में वही IP है। होस्टेड मेल सेवा आम तौर पर अपने सर्वरों के लिए यह काम करती है।</div></li>
	</ul>
	<p>
		नीचे SPF और DKIM की मिसालें हैं। अपने रिकॉर्ड में प्रदाताओं के दिए हुए नाम और मान इस्तेमाल करें।
	</p>
	<pre class='indent-c'><code class='block'>example.com.                     TXT    "v=spf1 ip4:203.0.113.25 ~all"
orders._domainkey.example.com.   CNAME  orders.keys.mailer.example.</code></pre>
	<p>
		इस SPF उदाहरण में सूची से बाहर के प्रेषक को <code class='inline'>~all</code> से सॉफ़्ट फ़ेल मिलता है। <code class='inline'>-all</code> से फ़ेल मिलता है। अगर प्रदाता DKIM के लिए CNAME दे, तो उसे DNS में एक उपनाम की तरह दर्ज करें। सार्वजनिक कुंजी प्रदाता के बताए नाम पर रहती है।
	</p>
	<p>
		Google Workspace के Admin console में <strong>Authenticate email</strong> खोलें। अपने डोमेन के लिए DKIM रिकॉर्ड बनाएँ, उसे DNS में दर्ज करें और प्रमाणीकरण शुरू करें। किसी बाहरी इनबॉक्स पर संदेश भेजकर देखें कि सफल हस्ताक्षर आपके डोमेन का है। दुकान या न्यूज़लेटर की सेवा के लिए उसके डैशबोर्ड के रिकॉर्ड और DNS-only CNAME के निर्देश अपनाएँ। हर सेवा से एक परीक्षण संदेश भेजें।
	</p>
	<h3>DMARC कैसे लागू करें?</h3>
	<p>
		अपने डोमेन से भेजने वाले सभी स्रोतों की सूची बनाएँ। इसमें मेलबॉक्स, रसीदें, खाते का पासवर्ड बदलने वाले संदेश, बिल और न्यूज़लेटर आ सकते हैं। जहाँ सुविधा हो, हर प्रेषक के लिए SPF और DKIM दोनों लगाएँ। फिर लोगों को मिलने वाले संदेशों में देखें कि DMARC सफल है।
	</p>
	<p>
		पहले समेकित रिपोर्ट मँगाएँ। यह एक उदाहरण है।
	</p>
	<pre class='indent-c'><code class='block'>_dmarc.example.com.  TXT  "v=DMARC1; p=none; rua=mailto:dmarc-reports@example.com"</code></pre>
	<p>
		<code class='inline'>p=none</code> पाने वाले सर्वरों से अपने सामान्य नियम लागू रखने को कहता है। भाग लेने वाले सर्वर रिपोर्ट में भेजने वाले स्रोत, संदेशों की संख्या और जाँच के नतीजे देते हैं। अगर रिपोर्ट किसी बाहरी सेवा पर जाएगी, तो उसके डोमेन पर आम तौर पर ऐसा DNS रिकॉर्ड चाहिए जो आपके डोमेन की रिपोर्ट लेने की अनुमति दे। अधिकतर रिपोर्टिंग सेवाएँ इसे सँभालती हैं।
	</p>
	<p>
		रिपोर्ट एक पूरे भेजने के चक्र तक देखें। कभी-कभार भेजे जाने वाले और फ़ॉरवर्ड किए गए संदेश भी ध्यान में रखें। जाने-पहचाने स्रोतों की विफलता का कारण ढूँढें और सेटिंग बदलने के बाद दोबारा जाँचें। नतीजे समझ में आने पर <code class='inline'>p=quarantine</code> पर विचार करें, जो सर्वरों से विफल संदेशों को संदिग्ध मानने को कहता है। <code class='inline'>p=reject</code> उनसे ऐसे संदेश अस्वीकार करने को कहता है। आख़िरी फ़ैसला पाने वाले सर्वर का है।
	</p>
	<p>
		RFC 9989 के अनुसार जिन डोमेनों के उपयोगकर्ता मेलिंग सूचियों पर लिखते हैं, उन्हें <code class='inline'>p=reject</code> से बचना चाहिए क्योंकि इससे सूची का सही मेल भी रुक सकता है। अगर ऐसा डोमेन फिर भी इसे अपनाना चाहता है, तो RFC पहले <code class='inline'>p=none</code> और फिर <code class='inline'>p=quarantine</code> पर कम से कम एक-एक महीने की रिपोर्टों की तुलना करने को कहता है। नए मानक से प्रतिशत के हिसाब से नीति लगाने वाला पुराना <code class='inline'>pct</code> टैग हटा दिया गया है।
	</p>
	<h3>न्यूज़लेटर कैसे भेजें?</h3>
	<p>
		रोज़मर्रा के संदेशों और जवाबों के लिए ऐसा पता रखें जिसे पाठक पहचानते हैं। अगर आप सहमति देने वाले पाठकों को नियमित न्यूज़लेटर भेजते हैं, तो <code class='inline'>news.example.com</code> जैसे सबडोमेन से न्यूज़लेटर की पहचान और रिपोर्ट अलग दिख सकती हैं। मुख्य डोमेन की प्रतिष्ठा का असर सबडोमेन पर भी पड़ सकता है। भेजने वाले प्लेटफ़ॉर्म के माँगे हुए रिकॉर्ड लगाएँ और जाँचें कि जवाब कहाँ पहुँचते हैं।
	</p>
	<p>
		बड़ी मात्रा में मेल भेजते समय Gmail और Yahoo की मौजूदा शर्तें देखें। दोनों को SPF, DKIM और ऐसा DMARC चाहिए जो From डोमेन से मेल खाए। प्रचार और सदस्यता वाले संदेशों में एक क्लिक से सदस्यता छोड़ने की सुविधा और संदेश में दिखाई देने वाला लिंक रखें। सदस्यता छोड़ने के अनुरोध जल्दी लागू करें और स्पैम शिकायतें देखें। DMARC की सफल जाँच डोमेन के इस्तेमाल की पुष्टि करती है। संदेश इनबॉक्स तक पहुँचेगा या नहीं, इस पर भेजने वाले की प्रतिष्ठा और स्पैम शिकायतों का भी असर पड़ता है।
	</p>
	<p>
		अगर आने वाले मेल के सर्वर भी आप चलाते हैं, तो MTA-STS समर्थित प्रेषकों से आपके सर्वर तक मेल पहुँचाते समय सत्यापित TLS इस्तेमाल करने को कह सकता है। TLS Reporting की रिपोर्ट बताती हैं कि इस तरह की डिलीवरी कहाँ विफल हुई। ये दोनों मेल पहुँचाने के दौरान इस्तेमाल होने वाले कनेक्शन से जुड़े हैं।
	</p>
	<p>
		नीति बदलने से पहले हर सेवा से एक असली परीक्षण संदेश भेजें। दिखाई देने वाला From डोमेन और जाँच में आए दोनों डोमेन मिलाएँ। फिर उन रास्तों से भी संदेश फ़ॉरवर्ड करके देखें जिनसे आपके पाठकों तक मेल पहुँचता है।
	</p>
	<h3>संदर्भ</h3>
	<ul class="list-bullet content-list">
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc7208.html" target="_blank" rel="noopener noreferrer">SPF (RFC 7208)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc6376.html" target="_blank" rel="noopener noreferrer">DKIM हस्ताक्षर (RFC 6376)</a> और <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8301.html" target="_blank" rel="noopener noreferrer">कुंजी इस्तेमाल के नए नियम (RFC 8301)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc9989.html" target="_blank" rel="noopener noreferrer">DMARC (RFC 9989)</a> और <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc9990.html" target="_blank" rel="noopener noreferrer">DMARC की समेकित रिपोर्टें (RFC 9990)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8601.html" target="_blank" rel="noopener noreferrer">Authentication-Results (RFC 8601)</a> और <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8617.html" target="_blank" rel="noopener noreferrer">ARC (RFC 8617)</a></div></li>
		<li><div><a class="content-link" href="https://support.google.com/a/answer/174124" target="_blank" rel="noopener noreferrer">Google Workspace में DKIM लगाना</a> और <a class="content-link" href="https://support.google.com/mail/answer/29436" target="_blank" rel="noopener noreferrer">Gmail में पूरे हेडर देखना</a></div></li>
		<li><div><a class="content-link" href="https://help.shopify.com/en/manual/intro-to-shopify/initial-setup/setup-your-email" target="_blank" rel="noopener noreferrer">Shopify में प्रेषक डोमेन की सेटिंग</a></div></li>
		<li><div><a class="content-link" href="https://support.google.com/mail/answer/81126" target="_blank" rel="noopener noreferrer">Gmail के प्रेषक दिशा-निर्देश</a> और <a class="content-link" href="https://senders.yahooinc.com/best-practices/" target="_blank" rel="noopener noreferrer">Yahoo की प्रेषक शर्तें</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8058.html" target="_blank" rel="noopener noreferrer">एक क्लिक में सदस्यता छोड़ने की सुविधा (RFC 8058)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8461.html" target="_blank" rel="noopener noreferrer">MTA-STS (RFC 8461)</a> और <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8460.html" target="_blank" rel="noopener noreferrer">SMTP TLS Reporting (RFC 8460)</a></div></li>
	</ul>
	<div id='content-body-separator' class='center'></div>
	<p>
		<em>एआई का खुलासा: यह लेख एआई (ChatGPT) की मदद से लिखा गया है। आपसे अनुरोध है कि इसमें गलतियाँ या छूटी हुई बातें बताएँ।</em>
	</p>

</div>
<?php require('../HTML/Fragment/Component_bottom.php') ?>