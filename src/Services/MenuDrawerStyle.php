<?php

namespace Elearnac\PageBuilder\Services;

/**
 * The phone half of a menu: the burger trigger, the backdrop and the fixed
 * drawer the content becomes under `MenuDrawerStyle::MOBILE_QUERY`.
 *
 * Extracted from MenuStyle because all three shapes (bar, vertical, mega)
 * now fold the same way — the only differences are WHICH element becomes
 * the drawer and WHAT desktop layout the builder previews instead. A
 * submenu hung under a bar item never gets any of this: the bar that
 * opened it already owns the drawer, so the caller skips this class
 * entirely in that case.
 */
final class MenuDrawerStyle
{
    /** Below this width a menu folds into a drawer. */
    public const MOBILE_QUERY = 'max-width:767px';

    /**
     * What the drawer flushes back to in the builder, per shape. The drawer
     * itself is always a fixed column, so each shape restores the layout it
     * has on a desktop — a bar is a row, an accordion a column, a mega a
     * wrapping row of columns.
     */
    private const FLUSH = [
        'bar' => 'position:static;inset-block:auto;width:auto;flex-direction:row;flex-wrap:wrap;'
            .'align-items:center;gap:var(--pbm-gap);padding:0;overflow:visible;background:transparent;'
            .'box-shadow:none;transform:none;transition:none',
        'vertical' => 'position:static;inset-block:auto;width:auto;gap:var(--pbm-gap);padding:0;'
            .'overflow:visible;background:transparent;box-shadow:none;transform:none;transition:none',
        'mega' => 'position:static;inset-block:auto;width:auto;flex-direction:row;flex-wrap:wrap;'
            .'gap:20px;padding:0;overflow:visible;background:transparent;box-shadow:none;transform:none;transition:none',
    ];

    /** The desktop layout a given shape previews inside the builder. */
    public static function flushFor(string $variant): string
    {
        return self::FLUSH[$variant] ?? self::FLUSH['bar'];
    }

    /**
     * @param  string  $content  the selector (scoped by $scope) that becomes the drawer
     * @param  string  $flush  the desktop layout the builder previews instead
     * @param  string  $extra  shape-specific rules, already inside the query
     */
    public static function rules(string $scope, string $content, string $flush, string $extra = ''): string
    {
        return self::burger($scope).self::drawer($scope, $content, $flush, $extra);
    }

    /**
     * The trigger starts hidden: only the media query below reveals it, so a
     * desktop menu never shows a «منو» button.
     *
     * The backdrop carries no default display: x-cloak hides it before
     * Alpine boots and x-show owns it from then on.
     */
    private static function burger(string $scope): string
    {
        return $scope.' .pb-menu-burger{display:none;align-items:center;gap:8px;padding:10px 16px;'
            .'border:1px solid var(--pbm-panel-border);border-radius:var(--pbm-radius);'
            .'background:var(--pbm-burger-bg);color:var(--pbm-burger-color);font-size:var(--pbm-font);cursor:pointer}'
            .'.dark '.$scope.' .pb-menu-burger{background:var(--pbm-burger-bg-dark);color:var(--pbm-burger-color-dark);'
                .'border-color:var(--pbm-panel-border-dark)}'
            .$scope.' .pb-menu-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:55}';
    }

    /**
     * Under 768px the content becomes a fixed drawer. The transform is
     * decided by three rules of equal specificity, so their order is
     * load-bearing: base → RTL mirror → open state → builder edit mode.
     */
    private static function drawer(string $scope, string $content, string $flush, string $extra): string
    {
        return '@media('.self::MOBILE_QUERY.'){'
            .$scope.' .pb-menu-burger{display:flex}'
            .$scope.' '.$content.'{position:fixed;inset-block:0;inset-inline-start:0;width:var(--pbm-drawer-w);'
                .'flex-direction:column;align-items:stretch;gap:2px;padding:14px;overflow-y:auto;'
                .'background:var(--pbm-panel-bg);box-shadow:0 0 40px rgba(15,23,42,.25);'
                .'transform:translateX(-100%);transition:transform .25s ease;z-index:60}'
            .'.dark '.$scope.' '.$content.'{background:var(--pbm-panel-bg-dark)}'
            .'[dir="rtl"] '.$scope.' '.$content.'{transform:translateX(100%)}'
            .$scope.' '.$content.'.pb-menu-is-open{transform:none}'
            .$extra
            .$scope.' .pb-menu-node{width:100%}'
            .$scope.' .pb-menu-panel{position:static;box-shadow:none;margin-top:4px}'
            // The builder always previews the desktop layout, whatever its width.
            .$scope.'.pb-menu-edit '.$content.'{'.$flush.'}'
            .$scope.'.pb-menu-edit .pb-menu-node{width:auto}'
            .$scope.'.pb-menu-edit .pb-menu-panel{position:absolute;box-shadow:0 18px 40px rgba(15,23,42,.16);margin-top:0}'
            .$scope.'.pb-menu-edit .pb-menu-burger,.pb-menu-edit .pb-menu-backdrop{display:none!important}'
            .'}';
    }

    /**
     * A phone drawer is one column wide, so a mega's columns must stack full
     * width instead of keeping their desktop share of the row. The builder
     * keeps the real layout, hence the :not().
     */
    public static function megaColumns(string $scope): string
    {
        return $scope.':not(.pb-menu-edit) .pb-mega-col{flex:0 0 auto;min-width:0;width:100%}';
    }
}
