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
- `img/`: book covers and photos (`logo.png`, `emblem.png` and `bob.jpg` are included but not used by the page yet)

## Not yet connected

- The contact form doesn't send messages yet; it shows a preview notice. Connect it to a form service or email handler.
- The "Buy the audiobook" button needs Square checkout connected.
- The Bible Knowledge Assessment and Marriage Questions buttons link to the prototype at teaching-believers.vibepreview.app. Point them at their final pages.
