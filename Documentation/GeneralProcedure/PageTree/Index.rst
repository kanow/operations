.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _pagetree:

===================
Suggested Page Tree
===================

Here is an example page tree for a firefighter website.
This is just a proposal for you and can be different to your site. I suggest
at least a sysfolder for the data,
and pages for list and single views for the things you need.

The news folder in my screen is just there in my develop environment and
not needed to get the extensions running.

You should create the page tree before you configure the settings. You need
the uids of these pages for the configuration.

.. image:: /Images/Backend/pagetree.png
   :alt: Example page tree for a firefighter website with operations
   :class: with-shadow

.. tip::

   Select "Operations data" in the field "Contains Plugin" of the sysfolder
   (page properties, tab "Behavior"). The page tree then shows the folder
   with a red folder icon.

.. note::

   The pages for the single views should be hidden in menu. You can set this
   in the page properties, tab "Access": disable the switch "Page enabled in menus".


.. image:: /Images/Backend/disable-pageinmenu.png
   :alt: Switch to disable page in menu
   :class: with-shadow
