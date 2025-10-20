import { useState, useEffect } from "react"
import { View, Text, TextInput, TouchableOpacity, Image, StyleSheet, Alert } from "react-native"
import { SafeAreaView } from "react-native-safe-area-context"
import { Ionicons } from "@expo/vector-icons"
import * as ImagePicker from "expo-image-picker"
import AsyncStorage from "@react-native-async-storage/async-storage"
import { useRouter } from "expo-router"
import CustomButton from "../assets/components/CustomButton"
import api from "../constants/axios"


export default function EditProfile() {
  const router = useRouter()
  const [name, setName] = useState("")
  const [profilePic, setProfilePic] = useState(null)
  const [bio, setBio] = useState("")
  const [educationLevel, setEducationLevel] = useState("")
  const [section, setSection] = useState("")
  const [strand, setStrand] = useState("")
  const [department, setDepartment] = useState("")
  const [loading, setLoading] = useState(false)

  // Load user data
  useEffect(() => {
    const loadUser = async () => {
      try {
        const storedUser = await AsyncStorage.getItem("user")
        if (storedUser) {
          const parsed = JSON.parse(storedUser)
          setName(parsed.name || "")
          setProfilePic(parsed.profilePic || null)
          setBio(parsed.bio || "")
          setEducationLevel(parsed.educationLevel || "")
          setSection(parsed.section || "")
          setStrand(parsed.strand || "")
          setDepartment(parsed.department || "")
        }
      } catch (error) {
        console.log("Error loading user:", error)
      }
    }
    loadUser()
  }, [])

  // Pick image
  const pickImage = async () => {
    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      allowsEditing: true,
      aspect: [1, 1],
      quality: 0.7,
    })

    if (!result.canceled) {
      setProfilePic(result.assets[0].uri)
    }
  }

  // Save changes
  const handleSave = async () => {
    if (!name) {
      Alert.alert("Error", "Name cannot be empty")
      return
    }

    try {
      setLoading(true)
      
      // Get current user data
      const storedUser = await AsyncStorage.getItem("user")
      const parsed = storedUser ? JSON.parse(storedUser) : {}
      
      // Update profile on server
      const response = await api.put("/api/profile", {
        name: name,
        email: parsed.email,
        profile_pic: profilePic,
        bio: bio,
        education_level: educationLevel,
        section: section,
        strand: strand,
        department: department
      })
      
      if (response.data?.user) {
        // Update local storage with server response
        const updatedUser = { 
          ...parsed, 
          name: response.data.user.name, 
          profilePic: response.data.user.profile_pic,
          bio: response.data.user.bio,
          educationLevel: response.data.user.education_level,
          section: response.data.user.section,
          strand: response.data.user.strand,
          department: response.data.user.department
        }
        await AsyncStorage.setItem("user", JSON.stringify(updatedUser))
        Alert.alert("Success", "Profile updated successfully!")
        router.back() // go back to profile
      }
    } catch (error) {
      console.log("Error saving user:", error)
      console.log("Error response:", error.response?.data)
      const errorMessage = error.response?.data?.message || error.message || "Failed to update profile. Please try again."
      Alert.alert("Error", errorMessage)
    } finally {
      setLoading(false)
    }
  }

  return (
    <SafeAreaView style={{ flex: 1, backgroundColor: "white", padding: 20 }}>
      {/* Header */}
      <View style={{ flexDirection: "row", alignItems: "center", marginBottom: 20 }}>
        <TouchableOpacity onPress={() => router.back()} style={{ marginRight: 10 }}>
          <Ionicons name="arrow-back" size={24} color="black" />
        </TouchableOpacity>
        <Text style={{ fontSize: 20, fontWeight: "bold" }}>Edit Profile</Text>
      </View>

      {/* Profile Picture */}
      <View style={{ alignItems: "center", marginBottom: 30 }}>
        <TouchableOpacity onPress={pickImage}>
          <Image
            source={
              profilePic
                ? { uri: profilePic }
                : require("../assets/images/profile-pic.png")
            }
            style={{ width: 100, height: 100, borderRadius: 50 }}
          />
          <View
            style={{
              position: "absolute",
              bottom: 0,
              right: 0,
              backgroundColor: "#4A56E2",
              borderRadius: 20,
              padding: 6,
            }}
          >
            <Ionicons name="camera" size={16} color="white" />
          </View>
        </TouchableOpacity>
      </View>

      {/* Name Input */}
      <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Full Name</Text>
      <TextInput
        value={name}
        onChangeText={setName}
        style={{
          borderWidth: 1,
          borderColor: "#E0E0E0",
          borderRadius: 8,
          padding: 12,
          marginBottom: 20,
        }}
        placeholder="Enter your name"
      />

      {/* Bio Input */}
      <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Bio</Text>
      <TextInput
        value={bio}
        onChangeText={setBio}
        style={{
          borderWidth: 1,
          borderColor: "#E0E0E0",
          borderRadius: 8,
          padding: 12,
          marginBottom: 20,
          height: 80,
          textAlignVertical: "top",
        }}
        placeholder="Tell us about yourself..."
        multiline
        numberOfLines={3}
      />

      {/* Education Level */}
      <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Education Level</Text>
      <View style={{
        borderWidth: 1,
        borderColor: "#E0E0E0",
        borderRadius: 8,
        marginBottom: 20,
      }}>
        <TouchableOpacity
          style={{
            flexDirection: "row",
            alignItems: "center",
            padding: 12,
            backgroundColor: educationLevel === "Basic Education" ? "#4A56E2" : "transparent",
          }}
          onPress={() => setEducationLevel("Basic Education")}
        >
          <View style={{
            width: 20,
            height: 20,
            borderRadius: 10,
            borderWidth: 2,
            borderColor: educationLevel === "Basic Education" ? "white" : "#4A56E2",
            backgroundColor: educationLevel === "Basic Education" ? "white" : "transparent",
            marginRight: 10,
          }} />
          <Text style={{
            color: educationLevel === "Basic Education" ? "white" : "black",
            fontWeight: educationLevel === "Basic Education" ? "bold" : "normal",
          }}>Basic Education</Text>
        </TouchableOpacity>
        <TouchableOpacity
          style={{
            flexDirection: "row",
            alignItems: "center",
            padding: 12,
            backgroundColor: educationLevel === "College" ? "#4A56E2" : "transparent",
          }}
          onPress={() => setEducationLevel("College")}
        >
          <View style={{
            width: 20,
            height: 20,
            borderRadius: 10,
            borderWidth: 2,
            borderColor: educationLevel === "College" ? "white" : "#4A56E2",
            backgroundColor: educationLevel === "College" ? "white" : "transparent",
            marginRight: 10,
          }} />
          <Text style={{
            color: educationLevel === "College" ? "white" : "black",
            fontWeight: educationLevel === "College" ? "bold" : "normal",
          }}>College</Text>
        </TouchableOpacity>
      </View>

      {/* Section (for Basic Education) */}
      {educationLevel === "Basic Education" && (
        <>
          <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Section</Text>
          <TextInput
            value={section}
            onChangeText={setSection}
            style={{
              borderWidth: 1,
              borderColor: "#E0E0E0",
              borderRadius: 8,
              padding: 12,
              marginBottom: 20,
            }}
            placeholder="e.g., Grade 10 - Einstein"
          />
        </>
      )}

      {/* Strand (for Senior High) */}
      {educationLevel === "Basic Education" && (
        <>
          <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Strand (if Senior High)</Text>
          <TextInput
            value={strand}
            onChangeText={setStrand}
            style={{
              borderWidth: 1,
              borderColor: "#E0E0E0",
              borderRadius: 8,
              padding: 12,
              marginBottom: 20,
            }}
            placeholder="e.g., STEM, ABM, HUMSS, GAS"
          />
        </>
      )}

      {/* Department (for College) */}
      {educationLevel === "College" && (
        <>
          <Text style={{ marginBottom: 8, fontWeight: "bold" }}>Department</Text>
          <TextInput
            value={department}
            onChangeText={setDepartment}
            style={{
              borderWidth: 1,
              borderColor: "#E0E0E0",
              borderRadius: 8,
              padding: 12,
              marginBottom: 20,
            }}
            placeholder="e.g., Computer Science, Engineering, Business"
          />
        </>
      )}

      {/* Save Button */}
      <CustomButton
        title="Save Changes"
        handlePress={handleSave}
        containerStyles={{ backgroundColor: "#4A56E2" }}
        textStyles={{ color: "white" }}
        loading={loading}
      />
    </SafeAreaView>
  )
}