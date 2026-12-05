.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _addfrontendplugins:

====================
Add content elements
====================

Ok, you are almost ready with the configuration and preparing data in backend.
The last step before you see the results in frontend is creating the different Content Elements.

.. note::

   In older TYPO3 versions there were plugins with different views.
   Now there is one content element for each view.

`operations` comes with some different content element types.

For operations, resources and vehicles there are list and single view content elements. They do exactly what they say:
they show list and single views of operations, resources or vehicles.

The "Operations statistics" content element will show you the statistics of operations in the last years, grouped by
year and type.

Ok, let's go.

.. rst-class:: bignums

1. Select the module :guilabel:`Content > Layout` on the left and select the page in the page tree
   where you want to have the plugin and create a new content element.

   .. image:: /Images/Backend/create-content.png
      :alt: The button to create new content elements
      :class: with-shadow

2. Switch to the tab "Operations" in the modal box to see all entries. Choose your type.

   .. image:: /Images/Backend/AddNewContent.png
      :alt: Create new content elements
      :class: with-shadow

3. Switch to the tab "Plugin" in the content element and configure the settings for the selected type.

   .. image:: /Images/Backend/SwitchToPlugin.png
      :alt: Settings of the content element in the tab "Plugin"
      :class: with-shadow

   |

Repeat these steps to create all needed content types for the frontend. At least a single view for the operations.

.. tip::

   Use the site settings for the defaults and only define settings in the content elements to override them.

.. tip::

   Use TS-Config to define different `templateLayouts`,
   for setting in the "Template Options".

