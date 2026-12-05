export default class AuthorizePage extends IndexPage<import("flarum/forum/components/IndexPage").IIndexPageAttrs, any> {
    constructor();
    params: {};
    client: null;
    scopes: null;
    client_scope: any[];
    loading: boolean;
    is_authorized: boolean;
    submit_loading: boolean;
    display_mode: string;
    oninit(vnode: any): void;
    deny(): void;
    agree(): void;
    onsubmit(e: any): void;
}
import IndexPage from 'flarum/forum/components/IndexPage';
