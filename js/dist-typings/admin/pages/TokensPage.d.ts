export default class TokensPage extends Page<import("flarum/common/components/Page").IPageAttrs, undefined> {
    constructor();
    translationPrefix: string;
    scopes: any[];
    oninit(vnode: any): void;
    fields: any[] | undefined;
    view(): JSX.Element;
    deleteExpiredTokens(): void;
    showAddModal(): void;
}
import Page from 'flarum/common/components/Page';
