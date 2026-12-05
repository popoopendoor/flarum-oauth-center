export default class SettingsPage extends ExtensionPage<import("flarum/admin/components/ExtensionPage").ExtensionPageAttrs> {
    constructor();
    translationPrefix: string;
    pages: {
        index: typeof IndexPage;
        clients: typeof ClientsPage;
        scopes: typeof ScopesPage;
        tokens: typeof TokensPage;
    };
    icons: {
        index: string;
        clients: string;
        scopes: string;
        tokens: string;
    };
    content(): JSX.Element;
    menuButtons(page: any): Mithril.Vnode[];
    iconForPage(page: any): string;
    pageContent(page: any): JSX.Element | null;
}
import ExtensionPage from 'flarum/admin/components/ExtensionPage';
import IndexPage from "../pages/IndexPage";
import ClientsPage from "../pages/ClientsPage";
import ScopesPage from "../pages/ScopesPage";
import TokensPage from "../pages/TokensPage";
