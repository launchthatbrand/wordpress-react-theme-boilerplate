import { LayoutDashboard, LogOut, Settings, User } from "lucide-react";
import { Link, useLocation } from "react-router-dom";

export default function DashboardLayoutFull({ children }) {
  const location = useLocation();
  const userData = window.themeBoilerplateData?.user || {};

  const navItems = [
    { path: "/overview", label: "Overview", icon: LayoutDashboard },
    { path: "/profile", label: "Profile", icon: User },
    { path: "/settings", label: "Settings", icon: Settings },
  ];

  return (
    <div style={{ paddingTop: "var(--wp-admin--admin-bar--height, 0px)" }}>
      {/* Top Navigation */}
      <header className="sticky top-0 z-50 border-b bg-white">
        <div className="container mx-auto px-4">
          <div className="flex h-16 items-center justify-between">
            <div className="flex items-center gap-8">
              <nav className="hidden items-center gap-1 md:flex">
                {navItems.map((item) => {
                  const Icon = item.icon;
                  const isActive = location.pathname === item.path;
                  return (
                    <Link
                      key={item.path}
                      to={item.path}
                      className={`flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                        isActive ? "bg-blue-50 text-blue-600" : "text-gray-700 hover:bg-gray-100"
                      }`}
                    >
                      <Icon className="h-4 w-4" />
                      {item.label}
                    </Link>
                  );
                })}
              </nav>
            </div>

            <div className="flex items-center gap-4">
              <div className="hidden items-center gap-3 sm:flex">
                {userData.avatar && (
                  <img src={userData.avatar} alt={userData.name} className="h-8 w-8 rounded-full" />
                )}
                <div className="text-sm">
                  <p className="font-medium">{userData.name}</p>
                  <p className="text-xs text-gray-500">{userData.role}</p>
                </div>
              </div>

              <a
                href={window.themeBoilerplateData?.logoutUrl || "/wp-login.php?action=logout"}
                className="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
                title="Logout"
              >
                <LogOut className="h-4 w-4" />
                <span className="hidden sm:inline">Logout</span>
              </a>
            </div>
          </div>

          <nav className="flex items-center gap-1 overflow-x-auto pb-3 md:hidden">
            {navItems.map((item) => {
              const Icon = item.icon;
              const isActive = location.pathname === item.path;
              return (
                <Link
                  key={item.path}
                  to={item.path}
                  className={`flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                    isActive ? "bg-blue-50 text-blue-600" : "text-gray-700 hover:bg-gray-100"
                  }`}
                >
                  <Icon className="h-4 w-4" />
                  {item.label}
                </Link>
              );
            })}
          </nav>
        </div>
      </header>

      <main className="container mx-auto max-w-7xl p-6">{children}</main>
    </div>
  );
}
