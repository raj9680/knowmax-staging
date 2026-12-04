<?php
/**
 * Knowmax revamp: shared header for the new templates (DRAFT for staging).
 * Loaded with get_header( 'rev' ). Built once; page templates never edit this file.
 * Loads Google Fonts, Bootstrap 5.3.3 and assets/css/common-rev.css for the new templates only.
 */
$km = esc_url( get_template_directory_uri() . '/assets' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&amp;family=Geist+Mono:wght@400;500&amp;family=Instrument+Serif:ital@1&amp;display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo $km; ?>/css/common-rev.css?ver=1.0.0">
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="k7">
<header class="nx-hd"><div class="nx-w"><nav aria-label="Main" class="nx-bar">
<a aria-label="Knowmax home" class="kmx-a" href="#top"><span class="kmx play"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/logo-knowmax-rev.svg"/></span></a>
<ul class="nx-top">
<li class="nx-it"><button aria-haspopup="true" class="nx-tb" type="button">Platform<img alt="" decoding="async" height="12" src="<?php echo $km; ?>/svgs/icon-chevron-down-rev.svg" width="12"/></button>
<div class="nx-dd nx-mega"><div class="nx-pf">
<div class="nx-in"><b>The complete knowledge platform for CX</b></div>
<div class="nx-su nx-s1"><p>Create &amp; govern</p><a href="#">AI authoring<small>SOPs to articles &amp; flows</small></a><a href="#">Approvals &amp; audit<small>Versions, reviews, audit trail</small></a><a href="#">Knowledge intelligence<small>Content health &amp; quality</small></a><a href="#">Multilingual<small>Translation &amp; local search</small></a></div>
<div class="nx-su nx-s2"><p>Guide &amp; resolve</p><a href="#">Knowledge base<small>Articles, FAQs, documents</small></a><a href="#">Guided flows<small>Decision trees for any process</small></a><a href="#">Visual guides<small>Step-by-step picture guides</small></a><a href="#">AI answers<small>From approved content, with sources</small></a><a href="#">Automation<small>Actions inside guided steps</small></a></div>
<div class="nx-su nx-s3"><p>Learn &amp; coach</p><a href="#">Learning<small>Courses, assessments, certificates</small></a><a href="#">AI Coach<small>Role-play practice with scorecards</small></a><a href="#">Updates &amp; broadcasts<small>Every change reaches every agent</small></a></div>
<div class="nx-su nx-s4"><p>Connect</p><a href="#">Federation<small>Search across your existing repositories</small></a><a href="#">Integrations<small>Genesys, Salesforce, SAP, Zendesk &amp; more</small></a><a href="#">MCP &amp; APIs<small>For AI agents &amp; bots</small></a><a href="#">Your own LLM<small>Bring the model you trust</small></a></div>
<div class="nx-su nx-s5"><p>Technology &amp; security</p><a href="#">Platform architecture<small>Cloud or on-premises deployment</small></a><a href="#">Regional hosting<small>US, EU, Middle East, India</small></a><a href="#">Scale &amp; performance<small>Load, uptime &amp; response times</small></a><a href="#">Security &amp; compliance<small>ISO 27001, SOC 2, SSO</small></a><a href="#">AI governance<small>No training on your data</small></a></div>
</div></div></li>
<li class="nx-it"><button aria-haspopup="true" class="nx-tb" type="button">Solutions<img alt="" decoding="async" height="12" src="<?php echo $km; ?>/svgs/icon-chevron-down-rev.svg" width="12"/></button>
<div class="nx-dd nx-mega"><div class="nx-so">
<div class="nx-in"><b>Where knowledge is used</b><span>By the teams that serve your customers, the change you are making &amp; the industry you work in.</span></div>
<div class="nx-su nx-s1"><p>By team &amp; channel</p><a href="#">Contact centers</a><a href="#">AI agents &amp; help center</a><a href="#">Field &amp; branches</a></div>
<div class="nx-su nx-s2"><p>By initiative</p><a href="#">CCaaS or CRM transformation</a><a href="#">Consolidate scattered knowledge</a><a href="#">Roll out AI agents safely</a></div>
<div class="nx-su nx-s3"><p>By industry</p><div class="nx-ig"><a href="#">Banking &amp; Financial Services</a><a href="#">Insurance</a><a href="#">Communications</a><a href="#">Healthcare</a><a href="#">Retail</a><a href="#">Travel &amp; hospitality</a><a href="#">Gaming &amp; entertainment</a><a href="#">Public sector</a><a href="#">Automotive</a><a href="#">Utilities</a></div></div>
</div></div></li>
<li class="nx-it nx-sm"><button aria-haspopup="true" class="nx-tb" type="button">Why Knowmax<img alt="" decoding="async" height="12" src="<?php echo $km; ?>/svgs/icon-chevron-down-rev.svg" width="12"/></button>
<div class="nx-dd"><div class="nx-pnl nx-w-why"><div class="nx-cols"><div><h4>Knowledge platforms</h4><a href="#">Knowmax vs Shelf</a><a href="#">Knowmax vs KMS Lighthouse</a><a href="#">Knowmax vs eGain</a><a href="#">Knowmax vs Verint KM</a><h4>Evaluate</h4><a href="#">Buyer's guide &amp; RFP checklist</a><a href="#">ROI calculator</a></div><div><h4>CRM &amp; CCaaS knowledge bases</h4><a href="#">Knowmax vs Genesys KB</a><a href="#">Knowmax vs Salesforce KB</a><a href="#">Knowmax vs Zendesk Guide</a><h4>Legacy tools</h4><a href="#">Beyond SharePoint</a><a href="#">Beyond Confluence</a><a href="#">Beyond homegrown KB</a></div></div></div></div></li>
<li class="nx-it nx-sm"><button aria-haspopup="true" class="nx-tb" type="button">Knowledge Hub<img alt="" decoding="async" height="12" src="<?php echo $km; ?>/svgs/icon-chevron-down-rev.svg" width="12"/></button>
<div class="nx-dd"><div class="nx-pnl nx-w-lrn"><a href="#">Guides</a><a href="#">eBooks</a><a href="#">Success stories</a><a href="#">Blog</a><a href="#">Events</a></div></div></li>
<li class="nx-it nx-sm"><button aria-haspopup="true" class="nx-tb" type="button">Company<img alt="" decoding="async" height="12" src="<?php echo $km; ?>/svgs/icon-chevron-down-rev.svg" width="12"/></button>
<div class="nx-dd"><div class="nx-pnl nx-w-co"><a href="#">About</a><a href="#">Partners</a><a href="#">API docs</a><a href="#">Contact</a></div></div></li>
</ul>
<div class="nx-act"><a class="k-btn ink sm" href="#start">Book a demo</a>
<details class="nx-mb"><summary aria-label="Open menu"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/icon-menu-rev.svg" width="20"/></summary><div>
<details><summary>Platform</summary><h5>Create &amp; govern</h5><a href="#">AI authoring</a><a href="#">Approvals &amp; audit</a><a href="#">Knowledge intelligence</a><a href="#">Multilingual</a><h5>Guide &amp; resolve</h5><a href="#">Knowledge base</a><a href="#">Guided flows</a><a href="#">Visual guides</a><a href="#">AI answers</a><a href="#">Automation</a><h5>Learn &amp; coach</h5><a href="#">Learning</a><a href="#">AI Coach</a><a href="#">Updates &amp; broadcasts</a><h5>Connect</h5><a href="#">Federation</a><a href="#">Integrations</a><a href="#">MCP &amp; APIs</a><a href="#">Your own LLM</a><h5>Technology &amp; security</h5><a href="#">Platform architecture</a><a href="#">Regional hosting</a><a href="#">Scale &amp; performance</a><a href="#">Security &amp; compliance</a><a href="#">AI governance</a></details>
<details><summary>Solutions</summary><h5>By team &amp; channel</h5><a href="#">Contact centers</a><a href="#">AI agents &amp; help center</a><a href="#">Field &amp; branches</a><h5>By initiative</h5><a href="#">CCaaS or CRM transformation</a><a href="#">Consolidate scattered knowledge</a><a href="#">Roll out AI agents safely</a><h5>By industry</h5><a href="#">Banking &amp; Financial Services</a><a href="#">Insurance</a><a href="#">Communications</a><a href="#">Healthcare</a><a href="#">Retail</a><a href="#">Travel &amp; hospitality</a><a href="#">Gaming &amp; entertainment</a><a href="#">Public sector</a><a href="#">Automotive</a><a href="#">Utilities</a></details>
<details><summary>Why Knowmax</summary><h5>Knowledge platforms</h5><a href="#">Knowmax vs Shelf</a><a href="#">Knowmax vs KMS Lighthouse</a><a href="#">Knowmax vs eGain</a><a href="#">Knowmax vs Verint KM</a><h5>CRM &amp; CCaaS knowledge bases</h5><a href="#">Knowmax vs Genesys KB</a><a href="#">Knowmax vs Salesforce KB</a><a href="#">Knowmax vs Zendesk Guide</a><h5>Legacy tools</h5><a href="#">Beyond SharePoint</a><a href="#">Beyond Confluence</a><a href="#">Beyond homegrown KB</a><h5>Evaluate</h5><a href="#">Buyer's guide &amp; RFP checklist</a><a href="#">ROI calculator</a></details>
<details><summary>Knowledge Hub</summary><a href="#">Guides</a><a href="#">eBooks</a><a href="#">Success stories</a><a href="#">Blog</a><a href="#">Events</a></details>
<details><summary>Company</summary><a href="#">About</a><a href="#">Partners</a><a href="#">API docs</a><a href="#">Contact</a></details>
</div></details>
</div>
</nav></div></header>
