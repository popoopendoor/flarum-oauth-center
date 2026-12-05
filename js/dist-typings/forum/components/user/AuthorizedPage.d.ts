export default class AuthorizedPage extends UserPage<import("flarum/forum/components/UserPage").IUserPageAttrs, undefined> {
    constructor();
    records: any[];
    loading: boolean;
    nomore: boolean;
    page: number;
    oninit(vnode: any): void;
    loadRecords(): void;
    loadMore(): void;
    content(): JSX.Element;
}
import UserPage from 'flarum/forum/components/UserPage';
