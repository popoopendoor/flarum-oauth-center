export default class EditScopeModal extends FormModal<import("flarum/common/components/FormModal").IFormModalAttrs, undefined> {
    constructor();
    oninit(vnode: any): void;
    scope: any;
    fields: string[] | undefined;
    values: {} | undefined;
    title(): string | any[];
    content(): JSX.Element;
    onsubmit(e: any): void;
    renderFormGroups(fields: any): any;
}
import FormModal from 'flarum/common/components/FormModal';
