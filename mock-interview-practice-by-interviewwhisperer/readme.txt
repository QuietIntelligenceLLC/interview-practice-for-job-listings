=== Mock Interview Practice by InterviewWhisperer ===
Contributors: quietintelligence
Tags: job board, job listing, careers, mock interview, recruitment
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A "Practice the interview" button for your job listings. Applicants get questions from this very job ad and answer them out loud.

== Description ==

Your job ad already holds most of the interview. This plugin puts a button under each listing. A visitor who presses it sees the questions that this ad brings up, each with the line that it comes from, and answers them out loud in the browser.

**What an applicant gets**

* 10 to 15 questions for this job: from the lines of the ad, the yes or no questions (license, weekends, years), and the ones that almost everybody asks.
* The question out loud, a clock, and the answer as text.
* After each answer: time, pace, filler words, and the words of the ad that did not come up.
* Questions to ask at the end of the interview.
* No account, no price, no limit.

**What you get**

* A button at the end of each listing of WP Job Manager, WP Job Openings, Simple Job Board, Job Postings, JobWP and JobBoardWP. For another plugin, or your own post type, tick it in the settings.
* A block, "Mock interview practice", and a shortcode for any page: a career center, a course, a coaching site. Pick a field of work or type your own questions.
* A light and a dark look.
* Nothing slows your page down. The practice loads only when somebody presses the button.

The questions come from rules that we wrote, and no AI reads your ad. Nobody can know an interviewer's real list, and the practice says so.

= The shortcode =

`[mock_interview_practice]` on a job page takes the job of that page. On any other page:

`[mock_interview_practice field="nursing" label="Practice for nursing"]`

`[mock_interview_practice questions="Why this school?|What do you read?"]`

Fields: general, first-job, customer-service, retail, nursing, teaching, office, sales, marketing, project, data, it-support, software, design, security.

== External services ==

The practice page is our own free service at interviewwhisperer.app. The plugin opens it in a frame.

* When: only after a visitor presses the button. Before that, your site sends nothing and loads nothing from us.
* What it gets: the visitor's browser asks our server for the page, so our server sees the IP address and the browser, as with every web page. The title and the text of the job travel in the part of the address behind the #. Browsers never send that part, so our server does not get it.
* What stays in the browser: the voice and the answers. The visitor's own browser turns the voice into text, and some browsers use their maker's speech service for that (Google for Chrome, Microsoft for Edge, Apple for Safari). We get neither the sound nor the text.
* What we count: that a practice started, was answered and was finished, with the note that it came from a WordPress site. No name and no account.
* For people of 18 and older.

[Terms of use](https://interviewwhisperer.app/terms), [privacy policy](https://interviewwhisperer.app/privacy)

== Installation ==

1. Install and activate the plugin.
2. Open a job listing. The button is at the end.
3. Under Settings, Interview Practice, change the words on the button, the look, or the types of posts.

== Frequently Asked Questions ==

= Does the employer or the site owner see the answers? =

No. The answers stay in the visitor's browser. Nobody else gets them, and that includes us.

= Which browsers can listen? =

Chrome, Edge and Safari turn speech into text. In a browser that can't, such as Firefox, the visitor types the answer.

= Does it work on my own type of job posts? =

Yes, when the type is public. Tick it under Settings, Interview Practice.

= The button does not show up under a job =

Some themes and page builders print the job without the content filter of WordPress. Put the block or the shortcode into the template of the job page.

= Do you show ads or a link on my site? =

No. The plugin adds the button and nothing else to your page. The practice page inside the frame names its maker, InterviewWhisperer, at the bottom.

= Who makes this? =

Quiet Intelligence, a small software company. We sell InterviewWhisperer, an app that shows answers during a real interview, and some employers forbid such help. The practice has no part of that app and no ad for it. The last line in the frame names us, with a link to our free mock interview.

= Can I turn it off for one job? =

Not yet. Tell us in the support forum if you need it.

== Screenshots ==

1. The button under a job listing.
2. The questions that the job ad brings up.
3. An answer out loud, with the clock.
4. After the answer: time, pace, filler words.
5. The settings.

== Changelog ==

= 1.0.1 =
* The plugin has its final name. Nothing else changed.

= 1.0.0 =
* First version.
