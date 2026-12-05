import app from 'flarum/forum/app';
import Component from 'flarum/common/Component';

export default class ScopeComponent extends Component {
  view() {
    const { scope, client } = this.attrs;
    const icon = scope.scope_icon() || '';

    return (
      <div className="oauth-scope">
        <div className="oauth-scope-left">
          {icon.indexOf('fa-') > -1 ? (
            <i className={'oauth-scope-object fa-2x ' + icon} style="margin-left:2px;"></i>
          ) : (
            <img className="oauth-scope-object" src={icon} style="width:32px" />
          )}
        </div>
        <div className="oauth-scope-body">
          <h6 className="oauth-scope-heading">{scope.scope_name()}</h6>
          <small>
            {(scope.scope_desc() || '')
              .replace('{client_name}', client.client_name() || '')
              .replace('{user}', app.session.user ? app.session.user.attribute('displayName') : '')}
          </small>
        </div>
      </div>
    );
  }
}
