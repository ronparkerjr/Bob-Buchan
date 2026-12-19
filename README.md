# Teaching Believers: website redesign

A one-page website for Bob Buchan's Teaching Believers ministry: books, free resources, the gospel message, About Bob and a contact form.

## Framework

None. This is a static site built with plain HTML, CSS and a little vanilla JavaScript, all in `index.html`. Fonts (Fraunces and Figtree) load from Google Fonts.

## Build command

None needed. To run it, open `index.html` in a browser, or serve the folder with any static web server, for example:

    npx serve .

To deploy, upload `index.html` and the `img` folder to any static host (GitHub Pages, Netlify, Cloudflare Pages and so on).

## Environment variables

None. The site has no secrets or server-side configuration.

## Files

- `index.html`: the whole site (markup, styles and script)
- `img/`: book covers (including the First Love back cover), photos, the logo, the favicon (`emblem.png`) and the five assessment QR codes
- `saturated-group-discussion-questions.pdf`: free small-group discussion questions for Saturated, hosted with the site

## Web forms

The contact form and the First Love That Lasts order form send to teachingbelievers@gmail.com through [FormSubmit](https://formsubmit.co). To change the address, edit the `action` of both forms in `index.html`. FormSubmit emails an activation link to a new address on its first submission; nothing is delivered until that link is clicked.

## Not yet connected

- The "Buy the audiobook" buttons (Saturated and Revitalization, $3 each) need Square checkout connected, with the audio files delivered by email after payment. Do not publish the private Dropbox/iCloud source links. First Love That Lasts orders arrive by email with no payment taken. The overseas shipping cost is still to be decided.
- The Marriage Questions topics are waiting on Bob's "Let's Talk" question links; each topic currently says the questions are coming soon.
