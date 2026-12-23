<?php

// Design reference registry: drives the /design sidebar and section order.
// target: section id on the page (null = not documented yet).
// file:   views/components/design/sections/<file>.php, named after the component it documents
//         (card-patterns groups the purpose-built card components).
return [
  'Foundations' => [
    ['label' => 'Colors', 'target' => 'design-colors', 'file' => 'colors'],
    ['label' => 'Surfaces', 'target' => 'design-surfaces', 'file' => 'surfaces'],
    ['label' => 'Spacing & Layout', 'target' => 'design-spacing', 'file' => 'spacing'],
    ['label' => 'Borders & Radius', 'target' => 'design-borders', 'file' => 'borders'],
    ['label' => 'Shadows', 'target' => 'design-shadows', 'file' => 'shadows'],
    ['label' => 'Motion', 'target' => 'design-motion', 'file' => 'motion'],
    ['label' => 'Icons', 'target' => 'design-icons', 'file' => 'icons'],
  ],
  'Typography' => [
    ['label' => 'Font Family', 'target' => 'design-font-family', 'file' => 'font-family'],
    ['label' => 'Font Size', 'target' => 'design-font-size', 'file' => 'font-size'],
    ['label' => 'Font Weight', 'target' => 'design-font-weight', 'file' => 'font-weight'],
    ['label' => 'Font Color', 'target' => 'design-font-color', 'file' => 'font-color'],
    ['label' => 'Line Height', 'target' => 'design-line-height', 'file' => 'line-height'],
  ],
  'Grouping' => [
    ['label' => 'Layering & Grouping', 'target' => 'design-grouping', 'file' => 'grouping'],
    ['label' => 'Dividers', 'target' => 'design-dividers', 'file' => 'dividers'],
  ],
  'Actions' => [
    ['label' => 'Buttons', 'target' => 'design-buttons', 'file' => 'button'],
    ['label' => 'Links', 'target' => 'design-links', 'file' => 'link'],
  ],
  'Text Inputs' => [
    ['label' => 'Fields', 'target' => 'design-form-states', 'file' => 'field'],
    ['label' => 'Input', 'target' => 'design-input', 'file' => 'input'],
    ['label' => 'Textarea', 'target' => 'design-textarea', 'file' => 'textarea'],
    ['label' => 'Select', 'target' => 'design-select', 'file' => 'select'],
    ['label' => 'Input Group', 'target' => 'design-input-group', 'file' => 'input-group'],
    ['label' => 'Input Group Text', 'target' => 'design-input-group-text', 'file' => 'input-group-text'],
    ['label' => 'Stepper', 'target' => 'design-stepper', 'file' => 'stepper'],
    ['label' => 'File Upload', 'target' => 'design-file-upload', 'file' => 'file-upload'],
  ],
  'Selection' => [
    ['label' => 'Checkbox', 'target' => 'design-checkbox', 'file' => 'checkbox'],
    ['label' => 'Radio', 'target' => 'design-radio', 'file' => 'radio'],
    ['label' => 'Switch', 'target' => 'design-switch', 'file' => 'switch'],
    ['label' => 'Image Choices', 'target' => 'design-image-choices', 'file' => 'image-choices'],
    ['label' => 'Chips', 'target' => 'design-chips', 'file' => 'chip'],
  ],
  'Form Layout' => [
    ['label' => 'Form Section', 'target' => 'design-form-section', 'file' => 'form-section'],
    ['label' => 'Repeater', 'target' => 'design-repeater', 'file' => 'repeater'],
    ['label' => 'Forms & Validation', 'target' => null, 'file' => null],
  ],
  'Data Display' => [
    ['label' => 'Cards', 'target' => 'design-cards', 'file' => 'card'],
    ['label' => 'Card Patterns', 'target' => 'design-card-patterns', 'file' => 'card-patterns'],
    ['label' => 'Description List', 'target' => 'design-facts', 'file' => 'facts'],
    ['label' => 'Badges', 'target' => 'design-badges', 'file' => 'badge'],
    ['label' => 'Thumbnails', 'target' => 'design-thumbnails', 'file' => 'thumbnail'],
    ['label' => 'List Icon', 'target' => 'design-list-icon', 'file' => 'list-icon'],
    ['label' => 'List Thumb', 'target' => 'design-list-thumb', 'file' => 'list-thumb'],
    ['label' => 'Timeline', 'target' => 'design-timeline', 'file' => 'timeline'],
  ],
  'Navigation' => [
    ['label' => 'Tabs', 'target' => 'design-tabs', 'file' => 'tabs'],
    ['label' => 'Toggle Collapse', 'target' => 'design-toggle-collapse', 'file' => 'toggle-collapse'],
    ['label' => 'Breadcrumbs', 'target' => 'design-breadcrumbs', 'file' => 'breadcrumbs'],
    ['label' => 'Pagination', 'target' => 'design-pagination', 'file' => 'pagination'],
  ],
  'Feedback' => [
    ['label' => 'Alerts', 'target' => 'design-alerts', 'file' => 'alert'],
    ['label' => 'Loading', 'target' => 'design-loading', 'file' => 'loading'],
    ['label' => 'Progress', 'target' => 'design-progress', 'file' => 'progress'],
    ['label' => 'Empty States', 'target' => 'design-empty-states', 'file' => 'empty-state'],
    ['label' => 'Toasts', 'target' => null, 'file' => null],
  ],
  'Overlays' => [
    ['label' => 'Modal', 'target' => 'design-modal', 'file' => 'modal'],
    ['label' => 'Drawer', 'target' => 'design-drawer', 'file' => 'drawer'],
    ['label' => 'Dropdown', 'target' => 'design-dropdown', 'file' => 'dropdown'],
    ['label' => 'Tooltip', 'target' => 'design-tooltip', 'file' => 'tooltip'],
  ],
  'Dashboard' => [
    ['label' => 'Dashboard Header', 'target' => 'design-dashboard-header', 'file' => 'dashboard-header'],
    ['label' => 'Queue Row', 'target' => 'design-queue-row', 'file' => 'queue-row'],
    ['label' => 'Sidebar', 'target' => null, 'file' => null],
    ['label' => 'Header', 'target' => null, 'file' => null],
    ['label' => 'Data Tables', 'target' => null, 'file' => null],
    ['label' => 'Dashboard Summary', 'target' => null, 'file' => null],
  ],
  'Marketing' => [
    ['label' => 'Google Review', 'target' => 'design-google-review', 'file' => 'google-review'],
    ['label' => 'Marquee', 'target' => 'design-marquee', 'file' => 'marquee'],
  ],
];
