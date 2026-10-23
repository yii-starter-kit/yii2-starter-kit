# Upgrading to 6.0

6.0 is a major release. This guide lists every breaking change and what to change
in a fork. It grows as each phase of the modernization lands; sections that are
already final are complete.

## Automated checks

Run these against your fork to find the code that needs attention:

```bash
# Bootstrap 5 widgets
grep -rn 'yii\\bootstrap4' --include='*.php' api backend common console frontend

# Bootstrap 5 markup
grep -rn 'data-toggle=\|data-widget=\|img-circle\|ml-auto\|float-right\|badge-success\|badge-warning\|jumbotron\|input-group-append\|input-group-prepend' \
  --include='*.php' backend frontend common

# AdminLTE 4 layout classes
grep -rn 'main-sidebar\|content-wrapper\|main-header\|main-footer\|control-sidebar\|sidebar-mini\|sidebar-collapse' \
  --include='*.php' backend common
```

## Bootstrap 5

`yiisoft/yii2-bootstrap4` is replaced by `yiisoft/yii2-bootstrap5`, and the
`bsVersion` parameter in `common/config/base.php` is now `5.x`.

- Every `yii\bootstrap4\*` import becomes `yii\bootstrap5\*`. The class names are
  unchanged (`ActiveForm`, `Nav`, `NavBar`, `Breadcrumbs`, `Alert`, `Html`,
  `Carousel`, `LinkPager`, …), so the swap is mechanical.
- `kartik-v/yii2-widgets` stays at `^3.4`; it reads `bsVersion` from
  `Yii::$app->params` and emits Bootstrap 5 markup when it is `5.x`.

### Markup renamed by Bootstrap 5

| Bootstrap 4 | Bootstrap 5 |
| --- | --- |
| `data-toggle` | `data-bs-toggle` |
| `data-target` | `data-bs-target` |
| `ml-auto` / `mr-auto` | `ms-auto` / `me-auto` |
| `float-left` / `float-right` | `float-start` / `float-end` |
| `text-left` / `text-right` | `text-start` / `text-end` |
| `badge badge-success` | `badge text-bg-success` |
| `badge-pill` | `rounded-pill` |
| `img-circle` | `rounded-circle` |
| `dropdown-menu-right` | `dropdown-menu-end` |
| `input-group-append` / `-prepend` | no wrapper; the `.input-group-text` goes straight into `.input-group` |
| `form-group` | `mb-3` (the `bootstrap5` `ActiveField` adds it) |
| `btn-block` | `w-100` |
| `btn-default` | `btn-secondary` (or `btn-outline-secondary`) |
| `.close` | `.btn-close` |
| `.jumbotron` | `p-5 rounded-3` plus your own class (the starter kit uses `.site-hero`) |
| `.custom-control` | `.form-check` |

## AdminLTE 4

`almasaeed2010/adminlte` moves from 3.2 to 4.10. AdminLTE 4 is a ground-up
rewrite: it no longer ships jQuery plugins, the layout uses `.app-*` containers,
and every data attribute is namespaced under `data-lte-toggle`.

### Layout mapping

| AdminLTE 3 | AdminLTE 4 |
| --- | --- |
| `<body class="sidebar-mini">` | `<body class="layout-fixed sidebar-expand-lg">` |
| `.wrapper` | `.app-wrapper` |
| `.main-header` | `.app-header` |
| `.main-sidebar` | `.app-sidebar` (`bg-body-secondary shadow`, `data-bs-theme="dark"`) |
| `.sidebar` | `.sidebar-wrapper` |
| `.content-wrapper` | `<main class="app-main">` |
| `.content-header` | `.app-content-header` |
| `.content` | `.app-content` |
| `.main-footer` | `.app-footer` |
| `.brand-link` inside the aside | `.sidebar-brand > .brand-link` |
| `.nav-sidebar` / `.nav-pills` | `.sidebar-menu` |
| `data-widget="pushmenu"` | `data-lte-toggle="sidebar"` |
| `data-widget="treeview"` | `data-lte-toggle="treeview"` |
| `data-widget="collapse"` (cards) | `data-lte-toggle="card-collapse"` + `.card.collapsed-card` |
| `.box`, `.box-header`, `.box-title`, `.box-body` | `.card`, `.card-header`, `.card-title`, `.card-body` |
| `.box-tools.pull-right` | `.card-tools.float-end` |
| `.btn-box-tool` | `.btn.btn-tool` |
| `.btn-xs` | `.btn-sm` |
| Control sidebar (`.control-sidebar`) | Bootstrap offcanvas (`#backend-settings`) |
| `.user-panel`, `.elevation-2`, `.btn-flat`, `.back-to-top`, `.no-caret` | removed; use Bootstrap utilities |

Backend settings that no longer have an AdminLTE 4 equivalent were dropped from
the settings offcanvas: *Mini sidebar*, *Fixed sidebar*, *Fixed navbar*, *Fixed
footer*, *Sidebar flat style*, *Sidebar legacy style*, *Indent sidebar child
items* and *Disable sidebar hover/focus auto expand*. The layout is now always
`layout-fixed sidebar-expand-lg`.

`backend/widgets/MainSidebarMenu.php` was updated to emit the AdminLTE 4
sidebar markup: `nav-link > p`, `nav-arrow` carets and `badge ms-auto` badges.

## Assets from npm instead of Composer

The `npm-asset/font-awesome`, `npm-asset/html5shiv`, `npm-asset/jquery-slimscroll`
and `npm-asset/flot` Composer packages are gone. `@fortawesome/fontawesome-free`
and `flot` are installed with npm and published by `common\assets\FontAwesome`
and `common\assets\Flot` from `node_modules`, so `npm install` is now required
before the backend can render icons.

`common/assets/Html5shiv.php` and `common/assets/JquerySlimScroll.php` were
deleted: Bootstrap 5.3 dropped IE11 support, and AdminLTE 4 has no jQuery
scrollbar plugin. If your fork still depends on them, copy the classes back and
add the npm packages.
