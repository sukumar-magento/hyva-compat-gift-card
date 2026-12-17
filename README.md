# Mage2Expert Gift Card – Hyvä Compatibility

Makes [Mage2Expert Gift Card](https://magentoexpert.co.in/extensions/gift-card.html) work on stores that use
the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, admin settings, gift card products, code generation,
emails and totals. Its storefront uses RequireJS/jQuery widgets and Luma-only layout containers, so on Hyvä
the gift card fields do not appear on the product page. This module adds Hyvä (Alpine.js + Tailwind CSS)
versions of the storefront parts. They post to the base module's own controllers.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Gift Card](https://magentoexpert.co.in/extensions/gift-card.html)
  (`mage2expert/module-gift-card`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-gift-card
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's Tailwind classes are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

- **Gift card product page:** "Gift Card Details" inside the add-to-cart form
  - Predefined amounts as buttons (keyboard arrow keys supported) or an open amount field with the
    product's minimum and maximum
  - The product price updates to the chosen amount; amounts are converted to the base currency
    when the customer shops in another currency
  - Sender name and email, recipient name and email, and the personal message with its length limit,
    checked by the browser before the product is added
- **Cart:** "Apply Gift Card" block in the cart summary with the applied cards, discount, remaining balance
  (if enabled) and a Remove button
- **Cart totals:** gift card row in Hyvä's cart totals, shown after tax and before the grand total
- No RequireJS, jQuery or `x-magento-init` output from the module on Hyvä pages, and works with Hyvä's
  Content Security Policy (strict CSP) mode

Hyvä Default Theme uses the Luma checkout, where the base module's own gift card form and totals row keep
working. Hyvä Checkout is not covered by this module.

## How it works

The module registers with Hyvä's compatibility module fallback, so on Hyvä themes its templates replace the
base module's templates with the same path. Layout files use Hyvä's `hyva_` prefixed layout handles, so they
only apply to Hyvä themes. A small plugin on Hyvä's `StoreConfig` view model gives the gift card total a sort
order (90) in Hyvä's cart totals, unless `sales/totals_sort/mage2expert_giftcard` is already configured.
Luma themes keep using the base module unchanged.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
