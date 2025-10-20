import { Bell, Lock, Palette, Settings as SettingsIcon } from "lucide-react";

/**
 * Settings Route - Application settings page
 */
export default function Settings() {
  const settingsGroups = [
    {
      title: "Notifications",
      icon: Bell,
      description: "Manage your notification preferences",
      settings: [
        { label: "Email Notifications", enabled: true },
        { label: "Push Notifications", enabled: false },
        { label: "Weekly Digest", enabled: true },
      ],
    },
    {
      title: "Privacy",
      icon: Lock,
      description: "Control your privacy settings",
      settings: [
        { label: "Profile Visibility", enabled: true },
        { label: "Activity Status", enabled: true },
        { label: "Data Sharing", enabled: false },
      ],
    },
    {
      title: "Appearance",
      icon: Palette,
      description: "Customize your dashboard appearance",
      settings: [
        { label: "Dark Mode", enabled: false },
        { label: "Compact View", enabled: false },
        { label: "Animations", enabled: true },
      ],
    },
  ];

  return (
    <div>
      <div className="mb-8">
        <h1 className="mb-2 text-3xl font-bold">Settings</h1>
        <p className="text-gray-600">Manage your dashboard preferences</p>
      </div>

      <div className="space-y-6">
        {settingsGroups.map((group, index) => {
          const Icon = group.icon;
          return (
            <div key={index} className="rounded-lg bg-white p-6 shadow">
              <div className="mb-4 flex items-center gap-3">
                <div className="rounded-lg bg-blue-100 p-2">
                  <Icon className="h-5 w-5 text-blue-600" />
                </div>
                <div>
                  <h2 className="text-lg font-bold">{group.title}</h2>
                  <p className="text-sm text-gray-600">{group.description}</p>
                </div>
              </div>

              <div className="space-y-3">
                {group.settings.map((setting, idx) => (
                  <div
                    key={idx}
                    className="flex items-center justify-between rounded-lg bg-gray-50 p-3"
                  >
                    <span className="text-sm font-medium">{setting.label}</span>
                    <button
                      className={`relative inline-flex h-6 w-11 items-center rounded-full transition-colors ${
                        setting.enabled ? "bg-blue-600" : "bg-gray-300"
                      }`}
                      disabled
                    >
                      <span
                        className={`inline-block h-4 w-4 transform rounded-full bg-white transition-transform ${
                          setting.enabled ? "translate-x-6" : "translate-x-1"
                        }`}
                      />
                    </button>
                  </div>
                ))}
              </div>
            </div>
          );
        })}

        <div className="rounded-lg border border-blue-200 bg-blue-50 p-6">
          <div className="flex items-start gap-3">
            <SettingsIcon className="mt-0.5 h-5 w-5 text-blue-600" />
            <div>
              <h3 className="mb-1 font-medium text-blue-900">Settings Demo</h3>
              <p className="text-sm text-blue-800">
                These are example settings to demonstrate the layout. Connect these to your backend
                API to make them functional. Add your custom settings based on your application
                needs!
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
