export default class ScopesPage extends Page<import("flarum/common/components/Page").IPageAttrs, undefined> {
    constructor();
    translationPrefix: string;
    scopes: any[];
    oninit(vnode: any): void;
    fields: string[] | undefined;
    view(): JSX.Element;
    showEditModal(scope: any): void;
}
import Page from 'flarum/common/components/Page';
