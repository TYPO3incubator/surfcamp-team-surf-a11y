:navigation-title: Installation

..  _installation:

============
Installation
============

..  _installation-composer:

Install Documentation with Composer
=======================================

Install the extension via Composer:

..  code-block:: bash

    composer require surfcamp/surfa11y

See also `Installing extensions, TYPO3 Getting started <https://docs.typo3.org/permalink/t3start:installing-extensions>`_.

After installation, build the scanner image once:

..  code-block:: bash

    vendor/bin/typo3 surfa11y:setup

This builds the Docker image (`surfcamp/surfa11y-scanner`) locally from the bundled Dockerfile. The image is based on
`mcr.microsoft.com/playwright` and installs the required npm packages on top — no image registry or maintenance
required.
