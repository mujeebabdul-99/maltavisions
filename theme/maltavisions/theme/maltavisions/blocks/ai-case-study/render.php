<?php
/**
 * Block: AI case study
 *
 * STAGE 1 (static): markup copied 1:1 from the reference (source/sections/07-ai.html).
 * STAGE 2: replace hard-coded copy with ACF fields, keeping every element, class and attribute.
 *
 * @var array $block ACF block settings.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="ai" aria-labelledby="ai-title">
<div class="ai-wrap">

<div class="ai-intro">
<div>
<p class="ai-eyebrow">AI-assisted websites</p>
<h2 class="ai-h2" id="ai-title">AI built into the website, not bolted on.</h2>
</div>
<p class="ai-lede">We design and develop AI features inside WordPress: assistants that help your users, and workflows that do real work for them.</p>
</div>

<div class="ai-panel">
<div class="ai-copy">
<p class="ai-kicker"><b>Case study</b> · AI-assisted learning platform</p>
<h3 class="ai-h3">SpecterAI</h3>
<p class="ai-desc">A WordPress learning platform with an AI tutor on its lesson pages and AI evaluation of the solutions students submit. We built it end to end.</p>
<ul class="ai-roles" aria-label="What we did">
<li>Design</li>
<li>WordPress development</li>
<li>AI integration</li>
</ul>

<p class="ai-label" id="ai-how">How it works</p>
<ul class="ai-steps" aria-labelledby="ai-how">
<li><button class="ai-step" type="button" aria-pressed="true" aria-controls="ai-stage"><span class="ai-step-n" aria-hidden="true">01</span><span><span class="ai-step-t">Learn with an AI tutor</span><span class="ai-step-d">A built-in chatbot answers questions right on the lesson page.</span></span></button></li>
<li><button class="ai-step" type="button" aria-pressed="false" aria-controls="ai-stage"><span class="ai-step-n" aria-hidden="true">02</span><span><span class="ai-step-t">Submit a solution</span><span class="ai-step-d">Students send their work for evaluation from the same page.</span></span></button></li>
<li><button class="ai-step" type="button" aria-pressed="false" aria-controls="ai-stage"><span class="ai-step-n" aria-hidden="true">03</span><span><span class="ai-step-t">Get AI feedback</span><span class="ai-step-d">AI compares each submission with reference solutions hosted on AWS.</span></span></button></li>
</ul>

<div class="ai-ctas">
<a class="ai-btn" href="https://maltavisions.com/contact/">Discuss an AI project<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
</div>
</div>

<div class="ai-stage" id="ai-stage" role="img" aria-label="Illustration: a student asks the AI tutor a question on a lesson page and gets a simpler explanation.">
<div class="ai-stage-top"><p class="ai-stage-title">Lesson page with AI tutor</p><span class="ai-tag">Illustration</span></div>

<div class="ai-view is-on" aria-hidden="true">
<div class="ai-lesson"><strong>Lesson 4</strong><p>Read the lesson, then try the exercise below.</p><div class="ai-bar"></div><div class="ai-bar s"></div></div>
<div class="ai-msg user">Can you explain the second step more simply?</div>
<div class="ai-msg bot"><span class="ai-who">AI tutor</span>Sure. Here is the same idea, broken into smaller steps.</div>
</div>

<div class="ai-view" aria-hidden="true">
<div class="ai-sub">
<div class="ai-sub-h"><span>Your solution</span><span class="ai-tag">Exercise</span></div>
<div class="ai-bar"></div><div class="ai-bar"></div><div class="ai-bar s"></div><div class="ai-bar"></div><div class="ai-bar s"></div>
</div>
<span class="ai-fakebtn">Submit for evaluation</span>
</div>

<div class="ai-view" aria-hidden="true">
<div class="ai-flow">
<div class="ai-node"><b>Student solution</b><span>Submitted from the lesson</span></div>
<div class="ai-plus">+</div>
<div class="ai-node"><b>Reference solution</b><span>Hosted on AWS</span></div>
<div class="ai-down"></div>
<div class="ai-node core"><b>AI evaluation</b><span>Compares the two</span></div>
<div class="ai-down"></div>
<div class="ai-node out"><b>Feedback for the student</b><span>Shown back on the lesson page</span></div>
</div>
</div>

<p class="ai-note">Illustration of the SpecterAI flow, not a screenshot.</p>
</div>
</div>

</div>
</section>
