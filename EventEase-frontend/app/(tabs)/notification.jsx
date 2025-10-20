import {
  View,
  Text,
  ScrollView,
  Image,
  TouchableOpacity,
  Alert,
  Modal,
  TextInput,
} from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { useRouter } from "expo-router";
import AsyncStorage from "@react-native-async-storage/async-storage";
import React, { useEffect, useState } from "react";
import * as ImagePicker from "expo-image-picker";
import api from "@/constants/axios";
import { useFocusEffect } from "@react-navigation/native";

// Save attendance status to AsyncStorage
async function setAttendanceStatus(eventId, statusObj) {
  try {
    const existing = await AsyncStorage.getItem("attendanceStatus");
    let attendanceStatus = existing ? JSON.parse(existing) : {};
    attendanceStatus[eventId] = statusObj;
    await AsyncStorage.setItem(
      "attendanceStatus",
      JSON.stringify(attendanceStatus)
    );
  } catch (e) {
    console.log("Error saving attendance status", e);
  }
}

export default function Notification() {
  const router = useRouter();
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const fetchNotifications = async () => {
    try {
      setLoading(true);
      setError("");
      const userJson = await AsyncStorage.getItem('user');
      const user = userJson ? JSON.parse(userJson) : null;
      
      // Debug logging
      console.log('Current user:', user);
      console.log('User ID:', user?.id);
      
      if (!user?.id) {
        setError("No user found. Please log in again.");
        return;
      }
      
      console.log('Fetching notifications for user:', user.id);
      const res = await api.get("/api/notifications", { params: { user_id: user.id } });
      console.log('API Response:', res.data);
      
      const data = (res.data?.data || []).map((n) => {
        const created = new Date(n.created_at);
        return {
          id: String(n.id),
          title: n.title,
          time: created.toLocaleDateString(undefined, { year: "numeric", month: "long", day: "numeric" }),
          description: n.message || "",
          isRead: n.is_read,
        };
      });
      
      console.log('Processed notifications:', data);
      setNotifications(data);
    } catch (err) {
      console.error('Error fetching notifications:', err);
      setError("Failed to load notifications: " + (err.message || "Unknown error"));
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchNotifications();
  }, []);

  // Refresh notifications when tab is focused
  useFocusEffect(
    React.useCallback(() => {
      fetchNotifications();
    }, [])
  );

  const [modalVisible, setModalVisible] = useState(false);
  const [declineReason, setDeclineReason] = useState("");
  const [selectedEventId, setSelectedEventId] = useState(null);
  const [evidenceImage, setEvidenceImage] = useState(null);

  const openDeclineModal = (id) => {
    setSelectedEventId(id);
    setDeclineReason("");
    setEvidenceImage(null);
    setModalVisible(true);
  };

  const handleDeclineConfirm = async () => {
    if (!declineReason.trim()) {
      Alert.alert("Reason Required", "Please provide a reason for declining.");
      return;
    }

    await setAttendanceStatus(selectedEventId, {
      status: "absent",
      reason: declineReason,
      evidenceImage: evidenceImage || null,
    });

    setModalVisible(false);
    Alert.alert("Absent", "Your decline has been recorded.");
  };

  const handleJoinNow = async (id) => {
    const now = new Date();
    const timeString = now.toLocaleTimeString([], {
      hour: "2-digit",
      minute: "2-digit",
    });
    await setAttendanceStatus(id, {
      status: "checkedIn",
      checkedInTime: timeString,
    });
    router.push("/rfid-tap");
  };

  const pickImage = async () => {
    const { granted } =
      await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!granted) {
      Alert.alert(
        "Permission Required",
        "You need to allow access to your gallery to upload evidence."
      );
      return;
    }

    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      quality: 0.8,
    });

    if (!result.canceled && result.assets.length > 0) {
      setEvidenceImage(result.assets[0].uri);
    }
  };

  return (
    <SafeAreaView style={{ flex: 1, backgroundColor: "#4A56E2" }}>
      {/* Header */}
      <View style={{ padding: 16, backgroundColor: "#4A56E2" }}>
        <View style={{ flexDirection: "row", justifyContent: "space-between", alignItems: "center" }}>
          <Text
            style={{
              fontSize: 24,
              fontWeight: "bold",
              color: "white",
              marginBottom: 20,
            }}
          >
            Notification
          </Text>
          <TouchableOpacity
            onPress={fetchNotifications}
            style={{
              backgroundColor: "rgba(255,255,255,0.2)",
              paddingHorizontal: 12,
              paddingVertical: 6,
              borderRadius: 15,
            }}
          >
            <Text style={{ color: "white", fontSize: 12 }}>Refresh</Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Content */}
      <View
        style={{
          flex: 1,
          backgroundColor: "white",
          borderTopLeftRadius: 30,
          borderTopRightRadius: 30,
        }}
      >
        <ScrollView style={{ padding: 16 }}>
          {(loading ? [] : notifications).map((notification) => (
            <View
              key={notification.id}
              style={{
                backgroundColor: notification.isRead ? "white" : "#F5F5F5",
                borderRadius: 12,
                padding: 15,
                marginBottom: 15,
              }}
            >
              <View
                style={{
                  flexDirection: "row",
                  alignItems: "center",
                  marginBottom: 10,
                }}
              >
                <Image
                  source={require("@/assets/images/notification-icon.png")}
                  style={{ width: 40, height: 40, marginRight: 10 }}
                />
                <View style={{ flex: 1 }}>
                  <Text style={{ fontWeight: "bold" }}>
                    {notification.title}
                  </Text>
                  <Text style={{ fontSize: 12, color: "#9E9E9E" }}>
                    {notification.time}
                  </Text>
                </View>
              </View>

              <Text style={{ marginBottom: 15 }}>
                {notification.description}
              </Text>

              <View
                style={{
                  flexDirection: "row",
                  justifyContent: "space-between",
                }}
              >
                <TouchableOpacity
                  style={{
                    backgroundColor: "#4A56E2",
                    paddingVertical: 8,
                    paddingHorizontal: 15,
                    borderRadius: 20,
                  }}
                  onPress={() => handleJoinNow(notification.id)}
                >
                  <Text style={{ color: "white", fontSize: 12 }}>Join Now</Text>
                </TouchableOpacity>

                <TouchableOpacity
                  onPress={() => openDeclineModal(notification.id)}
                >
                  <Text style={{ color: "#9E9E9E", fontSize: 12 }}>Decline</Text>
                </TouchableOpacity>
              </View>
            </View>
          ))}
          {loading && (
            <View style={{ padding: 20, alignItems: "center" }}>
              <Text style={{ color: "#888" }}>Loading notifications...</Text>
            </View>
          )}
          
          {!loading && notifications.length === 0 && !error && (
            <View style={{ padding: 20, alignItems: "center" }}>
              <Text style={{ color: "#888", fontSize: 16 }}>No notifications</Text>
              <Text style={{ color: "#aaa", fontSize: 12, marginTop: 5 }}>
                New events will appear here
              </Text>
            </View>
          )}
          
          {error && (
            <View style={{ padding: 20, alignItems: "center" }}>
              <Text style={{ color: "#ff6b6b", fontSize: 16 }}>Error</Text>
              <Text style={{ color: "#888", fontSize: 12, marginTop: 5, textAlign: "center" }}>
                {error}
              </Text>
              <TouchableOpacity
                onPress={fetchNotifications}
                style={{
                  backgroundColor: "#4A56E2",
                  paddingHorizontal: 15,
                  paddingVertical: 8,
                  borderRadius: 20,
                  marginTop: 10,
                }}
              >
                <Text style={{ color: "white", fontSize: 12 }}>Retry</Text>
              </TouchableOpacity>
            </View>
          )}
        </ScrollView>
      </View>

      {/* Decline Reason Modal */}
      <Modal visible={modalVisible} transparent animationType="fade">
        <View
          style={{
            flex: 1,
            backgroundColor: "rgba(0,0,0,0.5)",
            justifyContent: "center",
            alignItems: "center",
            padding: 20,
          }}
        >
          <View
            style={{
              backgroundColor: "white",
              padding: 20,
              borderRadius: 12,
              width: "100%",
            }}
          >
            <Text
              style={{
                fontSize: 16,
                fontWeight: "bold",
                marginBottom: 10,
              }}
            >
              Reason for Declining
            </Text>

            {/* Reason Input */}
            <TextInput
              placeholder="Type your reason..."
              value={declineReason}
              onChangeText={setDeclineReason}
              multiline
              style={{
                borderWidth: 1,
                borderColor: "#ccc",
                borderRadius: 8,
                padding: 10,
                height: 80,
                marginBottom: 15,
                textAlignVertical: "top",
              }}
            />

            {/* Image Picker */}
            <TouchableOpacity
              onPress={pickImage}
              style={{
                backgroundColor: "#EAEAEA",
                padding: 10,
                borderRadius: 8,
                marginBottom: 10,
                alignItems: "center",
              }}
            >
              <Text style={{ color: "#4A56E2" }}>
                {evidenceImage
                  ? "Change Evidence Image"
                  : "Upload Evidence Image"}
              </Text>
            </TouchableOpacity>

            {/* Preview Image */}
            {evidenceImage && (
              <Image
                source={{ uri: evidenceImage }}
                style={{
                  width: "100%",
                  height: 150,
                  borderRadius: 8,
                  marginBottom: 10,
                }}
                resizeMode="cover"
              />
            )}

            {/* Modal Actions */}
            <View
              style={{
                flexDirection: "row",
                justifyContent: "flex-end",
                gap: 20,
              }}
            >
              <TouchableOpacity onPress={() => setModalVisible(false)}>
                <Text style={{ color: "#9E9E9E" }}>Cancel</Text>
              </TouchableOpacity>
              <TouchableOpacity onPress={handleDeclineConfirm}>
                <Text style={{ color: "#4A56E2", fontWeight: "bold" }}>
                  Submit
                </Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>
    </SafeAreaView>
  );
}
