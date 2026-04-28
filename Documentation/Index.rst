..  _start:

=============
Documentation
=============

Surfa11y

A TYPO3 extension that runs automated accessibility audits against your site's pages
using [axe-core](https://github.com/dequelabs/axe-core) via Playwright. The scanner runs in a self-contained Docker
image built on top of Microsoft's official Playwright image, so no Node.js or browser setup is required on the host.

..  toctree::
    :glob:
    :titlesonly:
    :hidden:

    */Index
    Installation
    *

..  card-grid::
    :columns: 1
    :columns-md: 2
    :gap: 4
    :class: pb-4
    :card-height: 100

    ..  card:: :ref:`Installation <installation>`

        Explains how to install this extension in Composer-based and Classic
        TYPO3 installations.
