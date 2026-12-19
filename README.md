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
- `img/`: book covers (including the First Love back cover), photos, the logo and the five assessment QR codes (`emblem.png` is included but not used by the page yet)

## Not yet connected

- The contact form doesn't send messages yet; it shows a notice instead. Connect it to a form service or email handler.
- The "Buy the audiobook" button and the First Love That Lasts order form need Square checkout connected. The overseas shipping cost for First Love is still to be decided.
- The Marriage Questions topics are waiting on Bob's "Let's Talk" question links; each topic currently says the questions are coming soon.
