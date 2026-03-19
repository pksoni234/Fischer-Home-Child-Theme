

    let accounts = []
    const msalInstance = new msal.PublicClientApplication({
      auth: {
        // clientId: "7d47b3c0-7caa-4d28-824c-14886f0f64e8",
        clientId: "9726240f-fbaa-45ce-81b0-22b14bf14374", // "YOUR_CLIENT_ID", // Replace with your Microsoft Entra application client ID
        authority: "https://login.microsoftonline.com/1165062a-4ac5-448d-8346-84f6a6ab4786", //YOUR_TENANT_ID", // Replace with your tenant ID
        redirectUri: window.location.origin
      },
      cache: {
        cacheLocation: "sessionStorage",
        storeAuthStateInCookie: false
      }
    });

    const loginRequest = {
      scopes: ["https://api.powerplatform.com/CopilotStudio.Copilots.Invoke"]
    };

    function TypingIndicator({ isTyping }) {
      const typingDots = React.createElement(
        'div',
        {className: "typing-dots"},
        React.createElement("span", {className: "dot dot1"}),
        React.createElement("span", {className: "dot dot2"}),
        React.createElement("span", {className: "dot dot3"})
      );
 
      return React.createElement(
        'div',
        { className: `typing-indicator${true ? ' active' : ''}` },
        true
          ? typingDots // React.createElement('div', { className: 'typing-bubble' }, '...')
          : ''
      );
    }

    // async function getToken() {
    //   // Wait for MSAL to finish handling redirect response
    //   const response = await msalInstance.handleRedirectPromise();
 
    //   // Get all accounts after MSAL is setup
    //   accounts = msalInstance.getAllAccounts();
 
    //   if (accounts.length === 0 && response?.account) {
    //     // Add account from the response obtained
    //     accounts = [response.account];
    //   }
 
    //   if (accounts.length > 0) {
    //     return (await msalInstance.acquireTokenSilent({
    //       ...loginRequest,
    //       account: accounts[0]
    //     })).accessToken;
    //   } else {
    //     // No account found, trigger login via popup
    //     const loginResponse = msalInstance.loginRedirect({...loginRequest});
    //     return loginResponse.accessToken;
    //   }
    // }

    function parseJWT(token) {
      try {
        return JSON.parse(atob(token.split(".")[1]));
      } catch {
        return {}
      }
    }
 
    async function obtainSilentToken() {
      try{
        console.log("Trying to acquire token silently...");
        const activeAccount = msalInstance.getActiveAccount() || accounts[0];
        const silentTokenResponse = await msalInstance.acquireTokenSilent({
          ...loginRequest,
          account: activeAccount
        });
        storeTokens(silentTokenResponse.idToken, silentTokenResponse.accessToken);
      } catch(err) {
        console.error("Silent token renewal failed: " + err);
      }
    }
 
    function storeTokens(idToken, accessToken) {
      console.log("Storing retrieved tokens");
      const decodedIdToken = parseJWT(idToken);
      const decodedAccessToken = parseJWT(accessToken);
 
      sessionStorage.setItem("idToken", idToken);
      sessionStorage.setItem("accessToken", accessToken);
 
      scheduleTokenRefresh(parseJWT(idToken));
    }
 
    function scheduleTokenRefresh(decodedToken) {
      if (!decodedToken.exp) return;
      const expiresIn = decodedToken.exp * 1000 - Date.now();
      const refreshTime = Math.max(expiresIn - 5 * 60 * 1000, 0);
     
      if (refreshTimerRef) clearTimeout(refreshTimerRef);
      refreshTimerRef = setTimeout(obtainSilentToken, refreshTime);
    }
 
    async function login() {
      try {
        console.log("Initiating MSAL login redirect...");
        await msalInstance.loginRedirect(loginRequest);
      } catch (err) {
        console.error("MSAL login failed: " + err);
      }
    }
 
    async function getToken() {
      try {
        console.log("Getting ID and Access token from Entra");
        const response = await msalInstance.handleRedirectPromise();
       if (response) {
          console.log("Successfuly got the response from Entra");
          msalInstance.setActiveAccount(response.account);
          storeTokens(response.idToken, response.accessToken);
        } else {
          const accounts = msalInstance.getAllAccounts();
          if (accounts.length > 0) {
            console.log("User already logged in");
            msalInstance.setActiveAccount(accounts[0]);
            await obtainSilentToken();
          } else {
            console.log("No user logged in, initiating login redirect...");
            await login();
          }
        }
      } catch (err) {
        console.error("MSAL initialization error: " + err);
      }
    }

    async function startChat(token) {
      console.log("accessToken: " + token);
      const strategy = new window.CopilotStudioDirectToEngineChatAdapter.ThirdPartyPublishedBotStrategy({
        botSchema: 'crc4b_askGreg', // Replace with your Copilot Studio Agent schema name
        environmentEndpointURL: new URL('https://default1165062a4ac5448d834684f6a6ab47.86.environment.api.powerplatform.com/'), // Replace with your Power Platform environment endpoint
        getToken: () => token,
        transport: 'auto'
      });

      const directLine = window.CopilotStudioDirectToEngineChatAdapter.toDirectLineJS(
        window.CopilotStudioDirectToEngineChatAdapter.createHalfDuplexChatAdapter(strategy, { emitStartConversationEvent: true })
      );

      const { Components } = window.WebChat;
      const { useState, useEffect } = window.React;

      const App = () => {
        const [isTyping, setIsTyping] = useState(false);

        useEffect(() => {
          const sub = directLine.activity$.subscribe(activity => {
            if (
              activity.type === 'event' &&
              activity.name === 'DynamicPlanReceived' &&
              Array.isArray(activity?.value?.steps) &&
              activity.value.steps.some(step => step.includes('UniversalSearchTool'))
            ) {
              setIsTyping(true);
            } else if (
              activity.type === 'event' &&
              activity.name === 'DynamicPlanStepFinished' &&
              activity?.value?.taskDialogId === 'P:UniversalSearchTool'
            ) {
              setIsTyping(false);
            }
          });
          return () => sub.unsubscribe();
        }, []);

        return React.createElement(
          Components.AccessKeySinkSurface,
          {
            style: {
              display: 'flex',
              flexDirection: 'column',
              justifyContent: 'flex-end',
              height: '100%'
            }
          },
          React.createElement(Components.BasicToaster),
          React.createElement(Components.BasicTranscript),
          React.createElement(TypingIndicator, { isTyping }),
          React.createElement(Components.BasicSendBox)
        );
      };

      window.ReactDOM.render(
        React.createElement(
          window.WebChat.FluentThemeProvider,
          null,
          React.createElement(
            Components.Composer,
            {
              directLine,
              styleOptions: {
                backgroundColor: 'var(--colorNeutralBackground1)',
                bubbleBackground: 'var(--colorNeutralBackground2)',
                bubbleTextColor: 'var(--colorNeutralForeground1)',
                bubbleFromUserBackground: 'var(--colorBrandStroke2)',
                bubbleFromUserTextColor: 'var(--colorNeutralForeground1)',
                timestampColor: 'var(--colorNeutralForeground3)',
                bubbleBorderRadius: 10,
                bubbleFromUserBorderRadius: 10,
                hideUploadButton: true,
              }
            },
            React.createElement(App)
          )
        ),
        document.getElementById('webchat')
      );
    }

    document.addEventListener('DOMContentLoaded', async () => {
      try {
        await getToken();
        const accessToken = sessionStorage.getItem("accessToken");
        startChat(accessToken);
      } catch (e) {
        document.body.innerHTML = `<div style="color: red; font-family: sans-serif; padding: 1em;">Authentication failed: ${e.message}</div>`;
      }
    });
 