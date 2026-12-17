.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _adddata:

===================
Add data in backend
===================

If you've created the sysfolder for the data you can start creating the first operations data.
You should start with data for the relations. Types, vehicles, resources and assistance.


.. rst-class:: bignums


1. Go to the module :guilabel:`Content > Records` and select the sysfolder for the data of operations.

   .. image:: /Images/Backend/sysfolder-operations.png
      :alt: Sysfolder with operations data
      :class: with-shadow

   .. note::

      You need the translation of the sysfolder only if you have a multilanguage site and you are planning to
      translate the operation data.

   .. important::

      Without the translated sysfolder you can't translate the operation data!

2. Click on the button :guilabel:`Create new record` in the docheader to create new data.

   .. image:: /Images/Backend/button-createnew.png
      :alt: Button to create new data
      :class: with-shadow

3. Click on the text to choose the type of data you want to create.

   .. image:: /Images/Backend/choose-datatype.png
      :alt: List datatypes of operations
      :class: with-shadow

4. If you need categories, create new category data.

   .. image:: /Images/Backend/create-category.png
      :alt: Create a new category
      :class: with-shadow

   .. tip::

      Create a root/main category first that is the parent category for all operation categories.
      You can restrict the visibility of categories in frontend plugins and in operation data with the
      setting in Site Configuration.

5. Set the uid of the root category in the site settings to restrict the visible categories in frontend plugins
   and operation data. Go to the module :guilabel:`Sites > Settings`, edit the settings of your site and set
   "Root category" in the category "Operations".

   The setting is stored in the file :file:`config/sites/<identifier>/settings.yaml`:

   .. code-block:: yaml

      operations:
        rootCategory: 2

   .. hint::
      Add the folder :file:`config/sites/` to your version control.

   See also :ref:`Site set and settings <site-set>`.
