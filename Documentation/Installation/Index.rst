.. include:: ../Includes.txt



.. _installation:

============
Installation
============


There are various ways to install the extension. The preferred way is the installation with :ref:`Composer <t3start:installation-typo3>`.

.. code-block:: bash

   composer require kanow/operations

Or you can clone it directly from github. Please check whether your are in correct branch or version afterwards.

.. code-block:: bash

   git clone git@github.com:kanow/operations.git

The old way is downloading the extension in Extension Manager in TYPO3 backend or downloading a zip file
from https://extensions.typo3.org/extension/operations/ and upload those file in Extension Manager.

.. note::

   I'm only testing the installation method via composer.

You can find more information about installing TYPO3 Extensions in :ref:`Getting Started <t3start:extensions_index>` documentation of TYPO3.

.. note::

   In Composer based installations, extensions are active right after the installation.

After the installation, add the site set of `operations` to your site, see
:ref:`Site set and settings <site-set>`.

.. _update:

Update
======

Read the :ref:`changelog <changelog>` before you update to a new major
version. It lists the breaking changes, the changed behaviour and the
necessary steps, e.g. upgrade wizards.



