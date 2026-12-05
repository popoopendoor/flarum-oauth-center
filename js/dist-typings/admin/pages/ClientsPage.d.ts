export default class ClientsPage extends Page<import("flarum/common/components/Page").IPageAttrs, undefined> {
    constructor();
    translationPrefix: string;
    clients: any[];
    oninit(vnode: any): void;
    view(): JSX.Element;
    showEditModal(client: any): void;
}
import Page from 'flarum/common/components/Page';
