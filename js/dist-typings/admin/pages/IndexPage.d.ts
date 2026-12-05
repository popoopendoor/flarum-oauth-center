export default class IndexPage extends Page<import("flarum/common/components/Page").IPageAttrs, undefined> {
    constructor();
    oninit(vnode: any): void;
    saving: boolean | undefined;
    fields: string[] | undefined;
    values: {} | undefined;
    view(): JSX.Element;
    saveSingleSetting(setting: any, value: any): void;
    onsubmit(e: any): void;
}
import Page from 'flarum/common/components/Page';
