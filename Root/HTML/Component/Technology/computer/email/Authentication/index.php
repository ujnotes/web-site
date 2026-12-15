<div id='message'>
		<?php $alt='A magnifying glass rests over a check-marked wax seal that closes the envelope flap. The return address is highlighted on the envelope and the From address at the top of the letter.'; require('../HTML/Fragment/Component_cover.php') ?>
	<h2 class='center'><?php echo $desc; ?></h2>
	<h3>What is email authentication?</h3>
	<p>
		Email authentication lets a receiving mail server check whether a message is authorised to use the domain you see in its From address. If a receipt appears to come from <code class='inline'>orders@example.com</code>, the server can check for evidence that <code class='inline'>example.com</code> authorised the sending server or takes responsibility for the message through a digital signature.
	</p>
	<p>
		A message carries more than one sender identity. The <strong>visible From</strong> is the address shown in the inbox. The <strong>envelope sender</strong> is supplied to the receiving server during the SMTP conversation and usually tells it where to send a delivery failure. The final mail system normally records this address in the <code class='inline'>Return-Path</code> header. An order receipt might show <code class='inline'>orders@example.com</code> in the inbox and use <code class='inline'>bounce@mailer.example</code> for delivery failures.
	</p>
	<p>
		Think of a posted letter. The letterhead says who wrote it, while the return address on the envelope tells the post office where to send it if delivery fails. With email, a service can handle returns on behalf of someone else.
	</p>
	<h3>What do SPF, DKIM and DMARC check?</h3>
	<ul class="list-bullet content-list">
		<li><div><strong>SPF (Sender Policy Framework)</strong> checks whether the connecting server’s IP address is authorised by the envelope sender’s domain. The domain publishes the rules as a DNS TXT record. SPF can also check the server’s SMTP greeting, including when the envelope sender is empty.</div></li>
		<li><div><strong>DKIM (DomainKeys Identified Mail)</strong> lets a sending service sign the message. The <code class='inline'>DKIM-Signature</code> header contains a signing domain (<code class='inline'>d=</code>) and a selector (<code class='inline'>s=</code>). The receiving server uses both to find the public key in DNS and verify the signed headers and body.</div></li>
		<li><div><strong>DMARC (Domain-based Message Authentication, Reporting and Conformance)</strong> compares each passing authentication result with the domain in the visible From address. It also lets the domain owner ask for reports and express a preference for handling failures.</div></li>
	</ul>
	<p>
		DMARC passes when <strong>SPF passes and its authenticated domain aligns</strong>, or <strong>DKIM passes and its signing domain aligns</strong>. Either route is sufficient. Relaxed alignment, the default, accepts domains that share the same organisational domain. For example, <code class='inline'>bounce.example.com</code> and <code class='inline'>example.com</code> can align. Strict alignment requires an exact match. The <code class='inline'>aspf</code> and <code class='inline'>adkim</code> tags control these modes independently.
	</p>
	<p>
		An <strong>MX record</strong> answers a separate question. It directs incoming mail for a domain to the servers that receive it. The receiver tries the lowest preference number first. You can change an outgoing sender’s SPF or DKIM setup without changing where replies are delivered.
	</p>
	<link rel="stylesheet" href="/resource/components/dmarc-flow.css">
	<?php $img_title='dmarc-flow'; $ext='svg'; $alt='The receiving server checks SPF and DKIM. DMARC passes if either check passes with a domain that aligns with the visible From address.'; $center='true'; require('Fragment/Component_image.php') ?>
	<h3>Why can SPF pass for a store receipt sent by someone else?</h3>
	<p>
		Imagine a store uses <code class='inline'>orders@example.com</code> in From and lets its ecommerce platform use <code class='inline'>bounce@mailer.example</code> as the envelope sender. The platform also signs with <code class='inline'>d=example.com</code>. The receiving server might record this:
	</p>
	<pre class='indent-c'><code class='block'>From: Example Store &lt;orders@example.com&gt;
Return-Path: &lt;bounce@mailer.example&gt;
Authentication-Results: mx.example.net;
    spf=pass smtp.mailfrom=bounce@mailer.example;
    dkim=pass header.d=example.com header.s=orders;
    dmarc=pass header.from=example.com</code></pre>
	<p>
		SPF passes for <code class='inline'>mailer.example</code>. DKIM passes for <code class='inline'>example.com</code>, which matches the visible From domain, so DKIM supplies the DMARC pass. In this setup the receiver checks SPF at <code class='inline'>mailer.example</code>. If the platform instead uses a custom bounce domain under <code class='inline'>example.com</code>, follow its DNS instructions for that exact name.
	</p>
	<p>
		In Gmail on the web, open the message’s <strong>More</strong> menu and choose <strong>Show original</strong>. Start with the <code class='inline'>Authentication-Results</code> header added by your own mail provider. Compare <code class='inline'>smtp.mailfrom</code> and the passing DKIM signing domain with <code class='inline'>header.from</code>. If the results show <code class='inline'>header.i</code> without <code class='inline'>header.d</code>, find the corresponding <code class='inline'>DKIM-Signature</code> and read its <code class='inline'>d=</code> value. A message can carry several signatures.
	</p>
	<h3>What changes when a message is forwarded?</h3>
	<p>
		The final inbox sees a connection from the forwarder’s server, so the original SPF check may fail on that hop. A forwarder that uses the Sender Rewriting Scheme (SRS) puts its own domain in the envelope sender. SPF can then pass for the forwarder’s domain, which is usually outside the original sender’s organisational domain.
	</p>
	<p>
		An aligned DKIM signature can still carry DMARC through forwarding if the signed parts survive. A mailing list that adds a footer or alters a signed subject can break the signature. A forwarding service can use the Authenticated Received Chain (ARC) to record what passed before it handled the message. The final provider can use a valid ARC chain from a trusted intermediary when deciding what to do with the message.
	</p>
	<h3>Which DNS records should I check?</h3>
	<ul class="list-bullet content-list">
		<li><div><strong>SPF</strong> belongs on the envelope sender’s domain. Publish one SPF record per DNS name and keep the terms that trigger DNS queries within the ten-term limit, counting nested includes. Duplicate SPF records and excess lookups can return <code class='inline'>permerror</code>. Put the authorised senders before the final <code class='inline'>all</code> mechanism.</div></li>
		<li><div><strong>DKIM</strong> uses a TXT public key or a provider-supplied CNAME at a name such as <code class='inline'>orders._domainkey.example.com</code>. Use a different selector for each service or key rotation. Choose a 2048-bit RSA key when your provider supports it. Confirm the service is signing after DNS is in place.</div></li>
		<li><div><strong>DMARC</strong> uses TXT at a name such as <code class='inline'>_dmarc.example.com</code>. A subdomain can publish its own policy. When it inherits its organisational domain’s record, <code class='inline'>sp=</code> can set a separate policy for existing subdomains. Otherwise, they inherit <code class='inline'>p=</code>.</div></li>
		<li><div><strong>Server DNS</strong> matters if you run your own sending server. Check that the sending IP’s reverse DNS (PTR) points to a hostname whose A or AAAA record resolves back to that IP. A hosted mail provider usually takes care of this for its sending servers.</div></li>
	</ul>
	<p>
		Here are illustrative SPF and DKIM entries. Use the hosts and values supplied by your providers.
	</p>
	<pre class='indent-c'><code class='block'>example.com.                     TXT    "v=spf1 ip4:203.0.113.25 ~all"
orders._domainkey.example.com.   CNAME  orders.keys.mailer.example.</code></pre>
	<p>
		In the SPF example, <code class='inline'>~all</code> gives unlisted senders a soft fail. <code class='inline'>-all</code> gives them a fail. If a provider gives you a DKIM CNAME, publish it as a DNS alias. The public key stays at the provider’s target.
	</p>
	<p>
		For Google Workspace, use <strong>Authenticate email</strong> in the Admin console to generate a DKIM record for your domain, publish it and start authentication. Send a message to an external inbox and confirm the passing signature uses your domain. For a store or newsletter service, use the records shown in its dashboard. Follow its instructions for any DNS-only CNAMEs and send a test from that service as well.
	</p>
	<h3>How do I roll out DMARC?</h3>
	<p>
		List everything that sends using your domain, including mailboxes, receipts, account resets, invoices and newsletters. Set up both SPF and DKIM for each sender where supported, and test that the messages people actually receive pass DMARC.
	</p>
	<p>
		Start by asking for aggregate reports. This is an illustrative DNS record:
	</p>
	<pre class='indent-c'><code class='block'>_dmarc.example.com.  TXT  "v=DMARC1; p=none; rua=mailto:dmarc-reports@example.com"</code></pre>
	<p>
		<code class='inline'>p=none</code> asks receivers to keep their usual handling. Participating receivers send aggregate reports showing sending sources, message counts and authentication results. If reports go to an outside service, that destination generally needs a DNS record authorising reports for your domain. Most reporting services handle that part.
	</p>
	<p>
		Watch the reports through a full sending cycle, including occasional senders and forwarded mail. Investigate failures from sources you recognise and retest after changing their settings. Once the results are understood, consider <code class='inline'>p=quarantine</code>, which asks receivers to treat failures as suspicious. <code class='inline'>p=reject</code> asks them to refuse failures, while the final decision remains with each receiver. RFC 9989 advises domains whose users may post to mailing lists to avoid <code class='inline'>p=reject</code> because it can disrupt legitimate list mail. If such a domain still plans to use it, the RFC recommends comparing reports after at least a month each at <code class='inline'>p=none</code> and <code class='inline'>p=quarantine</code>. The current standard removed the old <code class='inline'>pct</code> sampling tag.
	</p>
	<h3>How should I send newsletters?</h3>
	<p>
		Use an address readers recognise for everyday mail and replies. If you send regular newsletters to people who opted in, a subdomain such as <code class='inline'>news.example.com</code> gives the newsletter its own sending identity and reporting. A subdomain can still share reputation signals with the main domain. Give it the authentication records required by the sending platform and test where replies go.
	</p>
	<p>
		For bulk senders, check the current Gmail and Yahoo requirements. Both call for SPF, DKIM and DMARC with alignment. Set up one-click unsubscribe and a visible unsubscribe link for marketing and subscription mail, honour opt-outs promptly, and monitor complaints. A DMARC pass verifies use of the domain. Inbox placement also depends on sending reputation and how often recipients report spam.
	</p>
	<p>
		If you also run incoming mail, MTA-STS can ask compatible senders to use validated TLS when delivering to your servers, and TLS Reporting can show where that transport failed. They address a different part of the mail path.
	</p>
	<p>
		Before changing a policy, send one real test from each service. Check the From domain and the two domains shown in the authentication results, then try the forwarding routes your readers use.
	</p>
	<h3>References</h3>
	<ul class="list-bullet content-list">
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc7208.html" target="_blank" rel="noopener noreferrer">SPF (RFC 7208)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc6376.html" target="_blank" rel="noopener noreferrer">DKIM signatures and key sizes (RFC 6376)</a> and <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8301.html" target="_blank" rel="noopener noreferrer">the key usage update (RFC 8301)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc9989.html" target="_blank" rel="noopener noreferrer">DMARC (RFC 9989)</a> and <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc9990.html" target="_blank" rel="noopener noreferrer">DMARC aggregate reporting (RFC 9990)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8601.html" target="_blank" rel="noopener noreferrer">Authentication-Results (RFC 8601)</a> and <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8617.html" target="_blank" rel="noopener noreferrer">ARC (RFC 8617)</a></div></li>
		<li><div><a class="content-link" href="https://support.google.com/a/answer/174124" target="_blank" rel="noopener noreferrer">Google Workspace DKIM setup</a> and <a class="content-link" href="https://support.google.com/mail/answer/29436" target="_blank" rel="noopener noreferrer">Gmail’s full-header guide</a></div></li>
		<li><div><a class="content-link" href="https://help.shopify.com/en/manual/intro-to-shopify/initial-setup/setup-your-email" target="_blank" rel="noopener noreferrer">Shopify sender domain setup</a></div></li>
		<li><div><a class="content-link" href="https://support.google.com/mail/answer/81126" target="_blank" rel="noopener noreferrer">Gmail sender guidelines</a> and <a class="content-link" href="https://senders.yahooinc.com/best-practices/" target="_blank" rel="noopener noreferrer">Yahoo sender requirements</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8058.html" target="_blank" rel="noopener noreferrer">One-click unsubscribe (RFC 8058)</a></div></li>
		<li><div><a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8461.html" target="_blank" rel="noopener noreferrer">MTA-STS (RFC 8461)</a> and <a class="content-link" href="https://www.rfc-editor.org/rfc/rfc8460.html" target="_blank" rel="noopener noreferrer">SMTP TLS Reporting (RFC 8460)</a></div></li>
	</ul>
	<div id='content-body-separator' class='center'></div>
	<p>
		<em>Ai disclosure: written with the help of AI (ChatGPT). You are encouraged to point out errors and omissions.</em>
	</p>

</div>
<?php require('../HTML/Fragment/Component_bottom.php') ?>