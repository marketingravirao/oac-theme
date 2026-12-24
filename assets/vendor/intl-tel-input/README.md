# intl-tel-input vendor files

This theme vendors intl-tel-input 29.5.13 (https://github.com/jackocnr/intl-tel-input), MIT licence (see LICENSE). Files are copied unchanged from the npm package's `dist` folder:

- `js/intlTelInput.min.js`: the phone field with its country picker.
- `js/utils.js`: formatting and validation (libphonenumber, Apache-2.0). Loaded in the background by `assets/js/enquiry.js`.
- `css/intlTelInput.min.css` with `img/flags*.webp`: keep the folder layout, the stylesheet loads `../img/flags.webp`.

Used by the enquiry forms (inc/enquiry.php). To update, copy the same files from a newer `dist` and change the version in `inc/assets.php`.
