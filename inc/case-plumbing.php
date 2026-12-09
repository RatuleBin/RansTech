<?php
/**
 * The plumbing AI receptionist case study, as real wp-admin content.
 *
 * This is NOT demo data and NOT a client result. It describes the service using
 * the same Ava flow the site already demos, and says so on the page. When a real
 * client will put their name and numbers to it, edit this entry in wp-admin and
 * replace the "Make this a real case study" section.
 *
 * Import it with one click from Settings -> RansTech Settings, or copy the
 * editor content below into Case Studies -> Add New.
 *
 * @package RansTechDigital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The editor content, in the small block subset the renderer understands:
 * H2, H3, paragraphs, bullet lists, and the pricing/call-flow fields.
 *
 * @return string
 */
function ranstech_plumbing_case_content() {
	return <<<'HTML'
It's 11:07 p.m. A homeowner is standing in water. They search for a plumber, tap the first number that looks local, and wait.

If that call hits voicemail, a lot of them hang up and dial the next company.

That is the job your AI receptionist is built for. The one in our demo is called Ava, and she picks up. She does not pretend to be a dispatcher with a truck already rolling. She does the first five minutes of the call so your team is not starting from a mumbled voicemail in the morning.

<h2>What it feels like in the shop</h2>

Most plumbing companies do not lose work because they are bad at plumbing. They lose it in the gaps:

<ul>
<li>Two trucks out, office line ringing</li>
<li>The person who answers the phone is also quoting a water heater</li>
<li>After 6 p.m., the phone is a black hole</li>
<li>Someone writes the address on a pad, then the pad stays in the van</li>
<li>An emergency and a slow drain get the same "we'll call you back"</li>
</ul>

By the time you listen to the message, the burst pipe has already called someone else.

<h2>What Ava does on the call</h2>

The flow is simple on purpose. A scared caller should not have to navigate a menu.

<h3>She answers</h3>

Day, night, lunch, Saturday. Before the second ring has finished.

<h3>She finds out if it's an emergency</h3>

An active leak, no water, a sewage backup, a water heater flooding a closet: those get flagged. A dripping faucet does not jump the queue.

<h3>She gets the address</h3>

Not "somewhere near the high school". A real location your technician can use.

<h3>She takes the booking request</h3>

Slot, callback number, and what they think is wrong.

<h3>She sends a text confirmation</h3>

The homeowner is not left wondering whether anyone heard them.

If they hang up before that, missed-call SMS can still catch them: a short text, the same questions, the same path into your system.

<h2>What it looks like when it fires</h2>

[img:case-plumbing-team.jpg|A plumber in the van at night, reading a job that already has an address and an urgency flag]

A plumber in the van at 9 p.m., phone lit up with a job that already has an address and an urgency flag on it. No call-back list to work through in the morning.

Your CRM gets the lead. The right person gets pinged when it's urgent. Follow-ups and reminders can run after that, so a non-urgent estimate does not die in a voicemail pile.

<h2>A normal after-hours call, step by step</h2>

<ol>
<li>The homeowner calls. Ava picks up.</li>
<li>What is going on: leak, clog, no hot water, something else.</li>
<li>Is water still running? Is it an emergency?</li>
<li>Address and callback number.</li>
<li>Request a time, or flag it for the on-call technician.</li>
<li>The details land in the CRM. Urgent ones notify the team. The caller gets a text: we have this.</li>
</ol>

You still decide who rolls. Ava does not diagnose the job, promise a price, or send a truck on her own.

<h2>What stays human</h2>

This only works if your people stay in charge. You set:

<ul>
<li>What counts as urgent</li>
<li>When a person has to take over</li>
<li>Whether a slot is a request or a confirmed booking</li>
<li>What Ava is never allowed to say. No medical-style advice, and no "we'll be there in 20 minutes" unless that is actually true</li>
</ul>

Weird calls, angry calls, "my neighbour's line is backing into my tub". Those go to a human.

<h2>What changes if this is running</h2>

Not magic. Just fewer holes in the day.

<ul>
<li>The 11 p.m. leak is a record in your system, not a voicemail you find at 7:40 a.m.</li>
<li>The office is not rewriting the same name, number and "water heater is out" into the CRM</li>
<li>Emergency or "can it wait until Thursday" is marked on the call, not guessed later</li>
<li>Missed calls get a text instead of silence</li>
<li>The lead, the urgency and the next step sit in one place</li>
</ul>

That is the whole point of the tagline: smarter work, people still in control.

<h2>Make this a real case study</h2>

This page is honest about the service. It is not a client result until it has:

<ul>
<li>A company name, or "a two-truck shop in [city]" if they would rather stay private</li>
<li>Before: after-hours voicemail, missed jobs, the office rewriting notes</li>
<li>After: calls logged, emergencies flagged, texts sent</li>
<li>One number you can stand behind, even a small one</li>
<li>A short quote from the owner, in their words</li>
</ul>

Until then there are no invented percentages and no made-up testimonial here. Plumbing owners can smell that.
HTML;
}
