.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _fluid-template-files:

===========================
Use your own template files
===========================

If you need changes on the Fluid template files, you should copy the needed
files to your :ref:`Site Package <t3start:creating-a-site-package>`.
You need the same folder structure as described here:
:ref:`Fluid Templates <t3sitepackage:fluid-templates>`.
Please copy the needed folders and files in your
:ref:`Site Package <t3start:creating-a-site-package>` ``Resources/Private`` folder.


You find those structure also in the extension:

* Resources/Private/Layouts
* Resources/Private/Templates
* Resources/Private/Partials

You don't need to copy all files. Just copy the files and folders you need.

.. note::

   If you copy files from subfolders, you must keep the existing subfolder
   structure also in your Site Packages!
   That means ``Templates/Operation/List.fluid.html`` must be copied to a
   subfolder ``Operation`` in your ``Templates`` folder.

After that you can change the paths to your own
:ref:`Site Package <t3start:creating-a-site-package>` in the
:ref:`site settings <site-set>`.
This way you can edit some files but not all. It's easier to check differences
if you upgrade `operations`.
Probably you have to change less files after updating.


Change the template paths in the site settings
""""""""""""""""""""""""""""""""""""""""""""""
Set the paths in the module :guilabel:`Sites > Settings` (category "Operations")
or in the file :file:`config/sites/<identifier>/settings.yaml`:

.. code-block:: yaml

   operations:
     view:
       templateRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Templates/'
       partialRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Partials/'
       layoutRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Layouts/'

Without site set, use the TypoScript constants
:typoscript:`plugin.tx_operations.view.templateRootPath`,
:typoscript:`partialRootPath` and :typoscript:`layoutRootPath` instead.

.. tip::

   Settings which depend on the data in the database, e.g. the uid of the
   storage page, belong to the settings of the site. General settings like the
   template paths can also be set in the site set of your site package, so
   they are the same in all environments.
