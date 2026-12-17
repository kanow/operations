.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../../Includes.txt

.. _plugin-statistics:

========================
Statistics configuration
========================


Display operations statistics
=============================

Add a content element of the type "Operations statistics". Set a category if
you want and the number of years to show.
The storage page should already be set in the :ref:`site settings <site-set>`.
If not, you have to set it in the content element too.

This will show you all operations grouped by type and year depending on the
settings you did.

The setting "lastYears" define how many years descending from now should be
respected for the statistics.
It's the same setting as in the normal list and can be overridden directly in the "Operation Statistics" plugin.
Years without any operations will be ignored.


.. _statistics-filter:

Filter the statistics with links
================================

Links can filter the statistics by year (`begin`), operation type (`type`) and
category (`category`). The extension does not render such links itself. Add
them to your own template ``Operation/Statistics.fluid.html``, e.g. a menu with
all years:

.. code-block:: html

    <ul>
        <li><f:link.action action="statistics">All years</f:link.action></li>
        <f:for each="{availableYears}" as="year">
            <li class="{f:if(condition: '{demand.begin} == {year}', then: 'active')}">
                <f:link.action action="statistics" arguments="{demand: {begin: year}}">{year}</f:link.action>
            </li>
        </f:for>
    </ul>

These variables are available in the template for this purpose:

*  `availableYears`: the years without the filter, limited by "lastYears"
*  `types`: all operation types, e.g. for links with :html:`{demand: {type: type.uid}}`
*  `demand`: the active filter

Always create the links with :html:`<f:link.action>`. It adds the `cHash`, so
that every filtered page is cached separately. A form sent with the method POST
does not filter the statistics.


Change JavaScript for statistics
================================

If you need to adapt the chart, use your own JavaScript file and change the path to it in the template file
``Resources/Private/Templates/Operation/Statistics.fluid.html``:

.. code-block:: html

    <!-- chart library (Chart.js 2.9) -->
    <f:asset.script identifier="operationsChartLibrary" src="EXT:operations/Resources/Public/Js/Chart.js"/>
    <!-- change the path to your own JavaScript file -->
    <f:asset.script identifier="operationsChart" src="EXT:your_site_package/Resources/Public/JavaScript/MyChart.js"/>

I suggest to put those things in your own :ref:`Site Package <t3start:creating-a-site-package>`.
Using your own template files is described here: :ref:`Templates <fluid-template-files>`.


.. attention::

   Do not remove those table with data from the template!
   :html:`<table data-chart="operationsChart-{contentObjectData.uid}"
   class="operationsChart-{contentObjectData.uid} dataset">`
   That is used to generate the data in the chart.
   Hide the table with css if necessary.

.. tip::

   You can build a switch with little JavaScript that toggles the view.
   Showing the table or the chart.
   That is helpful for people with disabilities.
