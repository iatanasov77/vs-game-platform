/**
 * Manual
 * ======
 * https://stackoverflow.com/a/74220897/12693473
 * https://developer.mozilla.org/en-US/docs/Web/API/PerformanceNavigationTiming/type
 *
 * @var PerformanceNavigationTiming
 */
const navigationEntry = window.performance.getEntriesByType('navigation')[0];
const navigationType = navigationEntry.type;

export class NavigationType
{
    static isPageReload()
    {
        return navigationType === 'reload';
    }
    
    static isNavigation()
    {
        return navigationType === 'navigate';
    }
    
    static isBackForwarad()
    {
        return navigationType === 'back_forward';
    }
    
    static isPrerender()
    {
        return navigationType === 'prerender';
    }
}
