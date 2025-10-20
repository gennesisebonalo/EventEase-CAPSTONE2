import { View, Text, ScrollView, TouchableOpacity } from "react-native";
// Notifications: import dynamically later to avoid crashes if package not installed
import AsyncStorage from '@react-native-async-storage/async-storage';
import { SafeAreaView } from "react-native-safe-area-context";
import { Ionicons } from "@expo/vector-icons";
import { useEffect, useState } from "react";
import api from "@/constants/axios";

function formatDate(year, month, day) {
  return `${year}-${String(month).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
}

const monthNames = [
  "January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];

export default function Calendar() {
  const [events, setEvents] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    const fetchEvents = async () => {
      try {
        setLoading(true);
        const userJson = await AsyncStorage.getItem('user');
        const user = userJson ? JSON.parse(userJson) : null;
        const res = await api.get("/api/events", { params: { user_id: user?.id } });
        const items = (res.data?.data || []).map((e) => {
          const startDate = new Date(e.start_time);
          const endDate = new Date(e.end_time);
          return {
            id: e.id,
            title: e.title,
            description: e.description || "",
            time: startDate.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" }),
            date: `${startDate.getFullYear()}-${String(startDate.getMonth() + 1).padStart(2, "0")}-${String(startDate.getDate()).padStart(2, "0")}`,
            startAt: startDate,
            endAt: endDate,
          };
        });
        setEvents(items);
        try {
          const { scheduleNotificationAsync } = await import('expo-notifications');
          const scheduledKey = 'scheduledEventReminders_v1';
          const existingJson = await AsyncStorage.getItem(scheduledKey);
          const scheduled = existingJson ? JSON.parse(existingJson) : {};
          for (const ev of items) {
            const key = String(ev.id);
            if (!scheduled[key]) {
              if (ev.startAt > new Date()) {
                await scheduleNotificationAsync({
                  content: { title: 'Event starting', body: `${ev.title} starts now.` },
                  trigger: ev.startAt,
                });
              }
              if (ev.endAt > new Date()) {
                await scheduleNotificationAsync({
                  content: { title: 'Event ending', body: `${ev.title} ends now.` },
                  trigger: ev.endAt,
                });
              }
              scheduled[key] = true;
            }
          }
          await AsyncStorage.setItem(scheduledKey, JSON.stringify(scheduled));
        } catch {}
      } catch (err) {
        setError("Failed to load events");
        // eslint-disable-next-line no-console
        console.log(err);
      } finally {
        setLoading(false);
      }
    };
    fetchEvents();
    const interval = setInterval(fetchEvents, 15000);
    return () => clearInterval(interval);
  }, []);

  const days = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

  const today = new Date();
  const [currentYear, setCurrentYear] = useState(today.getFullYear());
  const [currentMonth, setCurrentMonth] = useState(today.getMonth() + 1);

  function getDaysInMonth(year, month) {
    return new Date(year, month, 0).getDate();
  }
  const numDays = getDaysInMonth(currentYear, currentMonth);
  const dates = Array.from({ length: numDays }, (_, i) => i + 1);

  const defaultSelected =
    today.getFullYear() === currentYear && today.getMonth() + 1 === currentMonth
      ? today.getDate()
      : 1;
  const [selectedDate, setSelectedDate] = useState(defaultSelected);

  function handleMonthChange(next) {
    let newMonth = currentMonth + (next ? 1 : -1);
    let newYear = currentYear;
    if (newMonth < 1) {
      newMonth = 12;
      newYear--;
    } else if (newMonth > 12) {
      newMonth = 1;
      newYear++;
    }
    setCurrentMonth(newMonth);
    setCurrentYear(newYear);
    setSelectedDate(1);
  }

  const selectedDateString = formatDate(currentYear, currentMonth, selectedDate);
  const eventsForSelectedDate = events.filter((e) => e.date === selectedDateString);

  const eventDates = events
    .filter((e) => e.date.startsWith(`${currentYear}-${String(currentMonth).padStart(2, "0")}`))
    .map((e) => Number(e.date.split("-")[2]));

  const monthlyEvents = events.filter((e) =>
    e.date.startsWith(`${currentYear}-${String(currentMonth).padStart(2, "0")}`)
  );

  return (
    <SafeAreaView style={{ flex: 1, backgroundColor: "#4A56E2" }}>
      {/* Header */}
      <View style={{ padding: 16, backgroundColor: "#4A56E2" }}>
        <Text style={{ fontSize: 24, fontWeight: "bold", color: "white", marginBottom: 20 }}>
          Event Calendar
        </Text>
      </View>

      <View
        style={{
          flex: 1,
          backgroundColor: "white",
          borderTopLeftRadius: 30,
          borderTopRightRadius: 30,
        }}
      >
        <ScrollView style={{ padding: 16 }}>
          {/* Month selector */}
          <View
            style={{
              flexDirection: "row",
              justifyContent: "space-between",
              alignItems: "center",
              marginBottom: 20,
            }}
          >
            <TouchableOpacity onPress={() => handleMonthChange(false)}>
              <Ionicons name="chevron-back" size={24} color="#666" />
            </TouchableOpacity>
            <Text style={{ fontSize: 18, fontWeight: "bold" }}>
              {monthNames[currentMonth - 1].toUpperCase()} {currentYear}
            </Text>
            <TouchableOpacity onPress={() => handleMonthChange(true)}>
              <Ionicons name="chevron-forward" size={24} color="#666" />
            </TouchableOpacity>
          </View>

          {/* Days of week */}
          <View
            style={{
              flexDirection: "row",
              justifyContent: "space-between",
              marginBottom: 15,
            }}
          >
            {days.map((day) => (
              <Text
                key={day}
                style={{
                  width: 40,
                  textAlign: "center",
                  color: "#666",
                  fontSize: 12,
                }}
              >
                {day}
              </Text>
            ))}
          </View>

          {/* Calendar grid */}
          <View
            style={{
              flexDirection: "row",
              flexWrap: "wrap",
              marginBottom: 30,
            }}
          >
            {dates.map((date) => {
              const hasEvent = eventDates.includes(date);
              const isSelected = selectedDate === date;

              return (
                <TouchableOpacity
                  key={date}
                  onPress={() => setSelectedDate(date)}
                  style={{
                    width: 40,
                    height: 40,
                    justifyContent: "center",
                    alignItems: "center",
                    marginBottom: 10,
                    borderRadius: 20,
                    backgroundColor: isSelected
                      ? "#4A56E2"
                      : hasEvent
                      ? "#DCE3FF"
                      : "transparent",
                  }}
                >
                  <Text
                    style={{
                      color: isSelected ? "white" : "black",
                      fontWeight: isSelected || hasEvent ? "bold" : "normal",
                    }}
                  >
                    {date}
                  </Text>
                  {hasEvent && (
                    <View
                      style={{
                        width: 4,
                        height: 4,
                        borderRadius: 2,
                        backgroundColor: isSelected ? "white" : "#4A56E2",
                        position: "absolute",
                        bottom: 5,
                      }}
                    />
                  )}
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Events for selected date */}
          <View>
            <Text style={{ fontSize: 18, fontWeight: "bold", marginBottom: 15 }}>
              {loading ? "Loading..." : eventsForSelectedDate.length > 0 ? "Events" : error || "No Events"}
            </Text>
            <View style={{ gap: 15 }}>
              {eventsForSelectedDate.length > 0 ? (
                eventsForSelectedDate.map((event) => (
                  <View
                    key={event.id}
                    style={{
                      flexDirection: "row",
                      alignItems: "center",
                      backgroundColor: "#F5F5F5",
                      padding: 15,
                      borderRadius: 12,
                      borderLeftWidth: 4,
                      borderLeftColor: "#4A56E2",
                    }}
                  >
                    <View style={{ marginRight: 15 }}>
                      <Text style={{ fontWeight: "bold" }}>{event.time}</Text>
                    </View>
                    <View style={{ flex: 1 }}>
                      <Text style={{ fontWeight: "bold" }}>{event.title}</Text>
                      <Text style={{ color: "#666", marginTop: 5 }}>{event.description}</Text>
                    </View>
                  </View>
                ))
              ) : (
                <Text style={{ color: "#888" }}>No events for this date.</Text>
              )}
            </View>
          </View>
        </ScrollView>

        {/* ✅ Floating Monthly Events Box */}
        <View
          style={{
            position: "absolute",
            bottom: 20,
            right: 20,
            backgroundColor: "#F5F5F5",
            padding: 12,
            borderRadius: 10,
            maxHeight: 150,
            width: 200,
            shadowColor: "#000",
            shadowOffset: { width: 0, height: 2 },
            shadowOpacity: 0.3,
            shadowRadius: 4,
            elevation: 5,
          }}
        >
          <Text style={{ fontWeight: "bold", marginBottom: 8 }}>Events this month:</Text>
          <ScrollView>
            {monthlyEvents.length > 0 ? (
              monthlyEvents.map((event) => (
                <Text key={event.id} style={{ fontSize: 14, marginBottom: 4 }}>
                  📅 {event.date.split("-")[2]} - {event.title}
                </Text>
              ))
            ) : (
              <Text style={{ color: "#888" }}>No events scheduled this month.</Text>
            )}
          </ScrollView>
        </View>
      </View>
    </SafeAreaView>
  );
}
