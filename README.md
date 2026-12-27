# Mock Interview Practice by InterviewWhisperer

A free WordPress plugin. It puts a button under each job listing: **Practice the interview for this job**. The applicant sees the questions that this very job ad brings up, each with the line that it comes from, and answers them out loud in the browser.

![The questions that a job ad brings up](pictures/screenshot-2.png)

* 10 to 15 questions from the ad, the yes or no questions (license, weekends, years) and the ones that almost everybody asks
* An answer out loud, with a clock, as text, and then the time, the pace and the filler words
* Free, no account, no AI. Nobody but the applicant gets the answers
* Nothing loads before somebody presses the button

Try it on a made-up job: https://interviewwhisperer.app/interview-practice-for-job-boards?utm_source=github&utm_medium=repo&utm_campaign=wp_plugin

## Install

1. Download [mock-interview-practice-by-interviewwhisperer.zip](https://github.com/QuietIntelligenceLLC/interview-practice-for-job-listings/releases/latest/download/mock-interview-practice-by-interviewwhisperer.zip).
2. In your dashboard: Plugins, Add New, Upload Plugin.
3. Open a job. The button is at the end. Settings, Interview Practice has the words, the look and the types of posts.

Tested on WordPress 7.2 with WP Job Manager, WP Job Openings, Simple Job Board, Job Postings, JobWP and JobBoardWP. For your own type of job posts, tick it in the settings.

## On any page

The block "Mock interview practice", or the shortcode:

```
[mock_interview_practice field="nursing" label="Practice for nursing"]
[mock_interview_practice questions="Why this school?|What do you read?"]
```

## Not on WordPress?

One line in the template of the job page does the same:

```html
<script async src="https://interviewwhisperer.app/job-practice.js"></script>
```

## What leaves the browser

The practice page is our own free service at interviewwhisperer.app, in a frame. The text of the job travels behind the # of the address, which browsers don't send. The visitor's browser turns the voice into text. We get neither the sound nor the text. We count that a practice started, was answered and was finished. It's for people of 18 and older. [Terms](https://interviewwhisperer.app/terms), [privacy](https://interviewwhisperer.app/privacy).

## Who makes this

Quiet Intelligence, a small software company. We sell InterviewWhisperer, an app that shows answers during a real interview, and some employers forbid such help. The practice has no part of that app and no ad for it. The last line in the frame names us, with a link to our free mock interview.

License: GPL-2.0-or-later. The plugin is in the folder `mock-interview-practice-by-interviewwhisperer`, as plain PHP and JavaScript with no build step. Something doesn't work with your theme or your job plugin? Open an issue with its name.
